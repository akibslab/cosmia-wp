const path = require("path");
const glob = require("glob");
const MiniCssExtractPlugin = require("mini-css-extract-plugin");
const CssMinimizerPlugin = require("css-minimizer-webpack-plugin");
const TerserPlugin = require("terser-webpack-plugin");
const RemoveEmptyScriptsPlugin = require("webpack-remove-empty-scripts");
const { CleanWebpackPlugin } = require("clean-webpack-plugin");

// Custom minimizer for frontend icon CSS.
// Rewrites raw unicode glyphs back into standard safe ASCII escape sequences.
const minifyFrontendIcons = async (data, inputMap) => {
	const postcss = require("postcss");
	const cssnano = require("cssnano");

	const [[filename, input]] = Object.entries(data);

	// Custom PostCSS plugin to restore escaped unicode values
	const unicodeEscapePlugin = () => {
		return {
			postcssPlugin: "restore-unicode-escapes",
			Declaration(decl) {
				if (decl.prop === "content") {
					// Catch non-ASCII raw glyphs and transform them to hex escapes
					decl.value = decl.value.replace(/["']([\s\S]*?)["']/, (match, p1) => {
						let escaped = "";
						for (let i = 0; i < p1.length; i++) {
							const code = p1.charCodeAt(i);
							if (code > 127) {
								// Convert code to standard hexadecimal CSS format: \e943
								escaped += "\\" + code.toString(16);
							} else {
								escaped += p1.charAt(i);
							}
						}
						// Return wrapped back up in quotes
						return `"${escaped}"`;
					});
				}
			},
		};
	};
	unicodeEscapePlugin.postcss = true;

	const result = await postcss([
		unicodeEscapePlugin(), // 1. Put characters back to hex strings
		cssnano({
			preset: [
				"default",
				{
					normalizeUnicode: false,
					minifyFontValues: false,
				},
			],
		}),
	]).process(input, {
		from: filename,
		map: inputMap
			? {
					prev: inputMap,
					inline: false,
				}
			: false,
	});

	return {
		code: result.css,
		map: result.map ? result.map.toJSON() : undefined,
		warnings: result.warnings().map(warning => warning.toString()), // FIX: Removed the typo variable here
		errors: [],
	};
};

// Get entries from source folders
const getEntries = (type, ext) => {
	const entries = {};
	const pattern = `assets/src/${type}/**/*.${ext}`;
	const files = glob.sync(pattern);

	files.forEach(file => {
		const basename = path.basename(file);

		// Ignore SCSS partials
		if (type === "scss" && basename.startsWith("_")) {
			return;
		}

		// Get relative path from source directory
		const relativePath = path.relative(`assets/src/${type}`, file);
		const entryName = relativePath.replace(`.${ext}`, "");

		// Add prefix to identify type
		entries[`${type}-${entryName}`] = `./${file}`;
	});

	return entries;
};

module.exports = (env, argv) => {
	const isProduction = argv.mode === "production";

	// Get all source files
	const scssEntries = getEntries("scss", "scss");
	const jsEntries = getEntries("js", "js");

	// Combine all entries
	const allEntries = { ...scssEntries, ...jsEntries };

	return {
		entry: allEntries,

		output: {
			path: path.resolve(__dirname, "assets"),
			filename: pathData => {
				const chunkName = pathData.chunk.name;

				if (chunkName.startsWith("js-")) {
					// JS files: "js-admin/dashboard" -> "js/admin/dashboard.min.js"
					const jsPath = chunkName.replace("js-", "");
					return `js/${jsPath}.min.js`;
				}

				// SCSS files: will have empty JS removed by RemoveEmptyScriptsPlugin
				return `temp/${chunkName}.js`;
			},
		},

		module: {
			rules: [
				// SCSS to CSS
				{
					test: /\.scss$/,
					use: [
						MiniCssExtractPlugin.loader,
						"css-loader",
						{
							loader: "sass-loader",
							options: {
								sassOptions: {
									outputStyle: "compressed",
								},
							},
						},
					],
				},

				// Fonts - Keep same folder structure as source
				{
					test: /\.(woff|woff2|eot|ttf|svg)$/,
					type: "asset/resource",
					generator: {
						filename: pathData => {
							// Use path.posix to always get forward slashes
							const relativePath = path.posix.relative(
								"assets/src/fonts",
								pathData.filename.replace(/\\/g, "/") // Convert to forward slashes
							);

							return `fonts/${relativePath}`;
						},
					},
					include: path.resolve(__dirname, "assets/src/fonts"),
				},

				// Images - Keep same folder structure as source
				{
					test: /\.(png|jpg|jpeg|gif|webp|svg)$/i,
					type: "asset/resource",
					generator: {
						filename: pathData => {
							// Use path.posix to always get forward slashes
							const relativePath = path.posix.relative(
								"assets/src/images",
								pathData.filename.replace(/\\/g, "/") // Convert to forward slashes
							);

							return `images/${relativePath}`;
						},
					},
					include: path.resolve(__dirname, "assets/src/images"),
				},

				// JS processing (minify only)
				{
					test: /\.js$/,
					exclude: /node_modules/,
					use: {
						loader: "babel-loader",
						options: {
							presets: ["@babel/preset-env"],
							plugins: [],
						},
					},
				},
			],
		},

		plugins: [
			// Clean output folders before each build
			new CleanWebpackPlugin({
				cleanOnceBeforeBuildPatterns: [
					"assets/css/**/*",
					"assets/js/**/*",
					"assets/fonts/**/*",
					"assets/images/**/*",
					"assets/temp/**/*",
					"!assets/css/.gitkeep",
					"!assets/js/.gitkeep",
					"!assets/images/.gitkeep",
				],
				cleanAfterEveryBuildPatterns: ["assets/temp/**/*"],
				verbose: false,
			}),

			// Remove empty JS files generated from SCSS
			new RemoveEmptyScriptsPlugin(),

			// Extract CSS into separate files
			new MiniCssExtractPlugin({
				filename: pathData => {
					const chunkName = pathData.chunk.name;

					if (chunkName.startsWith("scss-")) {
						// CSS files: "scss-admin/dashboard" -> "css/admin/dashboard.min.css"
						const cssPath = chunkName.replace("scss-", "");
						return `css/${cssPath}.min.css`;
					}

					return `css/${chunkName}.min.css`;
				},
			}),
		],

		optimization: {
			minimize: isProduction,
			minimizer: [
				// For SCSS minification
				new CssMinimizerPlugin({
					minify: minifyFrontendIcons,
				}),

				// For JS minification
				new TerserPlugin({
					terserOptions: {
						compress: {
							drop_console: true, // Remove console.log in production
						},
						format: {
							comments: false, // Remove comments
						},
					},
					extractComments: false,
				}),
			],
		},

		// Performance hints
		performance: {
			hints: false,
			maxEntrypointSize: 512000,
			maxAssetSize: 512000,
		},

		// Add mode based configuration
		mode: isProduction ? "production" : "development",
		devtool: isProduction ? false : "source-map",
	};
};
