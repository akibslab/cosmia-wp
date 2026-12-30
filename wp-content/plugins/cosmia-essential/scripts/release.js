const fs = require("fs");
const path = require("path");
const AdmZip = require("adm-zip");
const { execSync } = require("child_process");

const pluginSlug = "cosmia-essential";
const buildDir = `${pluginSlug}-build`;
const zipName = `${pluginSlug}.zip`;

const exclude = [
	buildDir,
	".git",
	".github",
	".DS_Store",
	".vscode",
	".gitignore",
	".wordpress-org",
	".distignore",
	"node_modules",
	"assets/src",
	"assets/css/.gitkeep",
	"assets/images/.gitkeep",
	"assets/js/.gitkeep",
	"package.json",
	"package-lock.json",
	"webpack.config.js",
	"composer.json",
	"composer.lock",
	"scripts",
];

function run(cmd) {
	execSync(cmd, { stdio: "inherit" });
}

function shouldExclude(filePath) {
	const normalized = filePath.split(path.sep).join("/");
	const fileName = path.basename(normalized);

	// exclude .DS_Store everywhere
	if (fileName === ".DS_Store" || fileName.endsWith(".css.map") || fileName.endsWith(".js.map")) return true;

	return exclude.some(ex => {
		const normalizedEx = ex.split(path.sep).join("/");
		return normalized === normalizedEx || normalized.startsWith(normalizedEx + "/");
	});
}

function copyRecursive(src, dest) {
	if (shouldExclude(src)) return;

	const stat = fs.statSync(src);

	if (stat.isDirectory()) {
		fs.mkdirSync(dest, { recursive: true });
		fs.readdirSync(src).forEach(file => {
			copyRecursive(path.join(src, file), path.join(dest, file));
		});
	} else {
		fs.copyFileSync(src, dest);
	}
}

// clean
fs.rmSync(buildDir, { recursive: true, force: true });
fs.rmSync(zipName, { force: true });

// build assets
run("npm run build");

// install optimized composer deps
// try {
// 	run("composer install --no-dev --optimize-autoloader");
// } catch {
// 	console.warn("⚠️ Composer not found. Skipping optimized autoloading.");
// }

// create build dir
fs.mkdirSync(buildDir);

// copy everything except excluded
fs.readdirSync(process.cwd()).forEach(file => {
	if (shouldExclude(file)) return;
	copyRecursive(file, path.join(buildDir, file));
});

// zip it
const zip = new AdmZip();
zip.addLocalFolder(buildDir, pluginSlug); // zip.addLocalFolder(buildDir);
zip.writeZip(zipName);

// cleanup
fs.rmSync(buildDir, { recursive: true, force: true });

console.log("✅ Production ZIP created:", zipName);
