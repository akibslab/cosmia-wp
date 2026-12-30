# 🚀 Theme Junction Essential – WordPress Cosmia Plugin

A scalable, production-ready WordPress cosmia plugin designed for ThemeForest standards. Built with a modular architecture, PSR-4 autoloading, and deep Elementor integration.

---

## 📋 Requirements

Make sure your environment meets the following:

- PHP **8.0+**
- WordPress **6.0+**
- Elementor **3.5+**
- Node.js **16+**

---

## ⚡ Quick Start

### 1. Install the Plugin

```bash
git clone https://github.com/securesofts/tjn-plugin-cosmia.git
```

Or download and extract into:

```
/wp-content/plugins/
```

---

### 2. Rename Plugin

Rename the folder to match your project slug:

```
tjn-plugin-cosmia → cosmia-essential
```

---

### 3. Install Dependencies

```bash
cd cosmia-essential
npm install
```

---

### 4. Start Development

```bash
npm run dev
```

---

### 5. Production Build

```bash
npm run build
```

---

### 6. Activate Plugin

Go to **WordPress Admin → Plugins → Activate your plugin**

---

## ⚙️ Required Configuration

Before development, update all project-specific identifiers.

### 🔹 Plugin Metadata

Update in `plugin.php`:

- Plugin Name
- Description
- Text Domain

---

### 🔹 Global Replace (IMPORTANT)

Search & replace the following values across the project:

| Find Value | Replace With                    |
| ---------- | ------------------------------- |
| `COSMIA`   | YOUR_DEFINE (e.g. `ROVIX`)      |
| `Cosmia`   | YourPluginName (e.g. `Cosmia`)  |
| `cosmia`   | your-textdomain (e.g. `cosmia`) |

⚠️ Case-sensitive — do not mix cases.

---

### 🔹 Remove Git Files

```bash
rm -rf .git
```

---

## 📁 Project Structure

```
cosmia-essential/
│
├── plugin.php                # Main bootstrap file
├── package.json              # Node dependencies
├── webpack.config.js         # Asset pipeline
│
├── includes/                 # Core PHP (PSR-4)
│   ├── Core.php              # Plugin bootstrap
│   ├── Autoloader.php        # PSR-4 loader
│   │
│   ├── Assets/               # CSS/JS management
│   ├── Elementor/            # Elementor integration
│   ├── Options/              # Theme options
│   ├── Meta_Boxes/           # Meta box configs
│   ├── Hooks/                # Theme hooks
│   ├── Shortcodes/           # Shortcodes
│   ├── Sidebar/              # Widgets
│   ├── Framework/            # Redux / frameworks
│   ├── Helper/               # Utilities
│   └── Vendors/              # Third-party classes
│
├── assets/
│   ├── css/                  # Compiled CSS
│   ├── js/                   # Compiled JS
│   ├── fonts/
│   ├── images/
│   └── lib/                  # External libraries
│
├── assets/src/               # Source files
│   ├── scss/
│   ├── js/
│   ├── fonts/
│   └── images/
│
├── templates/                # Theme overrides
│
└── scripts/                  # Build scripts
```

---

## 🧑‍💻 Development Guide

### 🎨 Colors

- SCSS:  
  `assets/src/scss/frontend/utilities/_colors.scss`

- PHP Defaults:  
  `includes/Options/styling-options.php`

---

### 🔤 Typography

- Fonts enqueue:  
  `includes/Assets/Assets.php`

- SCSS:  
  `assets/src/scss/frontend/utilities/_typography.scss`

---

### 🧩 Templates Override

```
/templates/
```

---

### ⚙️ Theme Options

```
/includes/Options/
```

---

### 🎯 Global Assets

- SCSS:

  ```
  assets/src/scss/frontend/components/
  ```

- JS:
  ```
  assets/src/js/frontend/frontend.js
  ```

---

## ⚡ Elementor Integration

### 🧠 Manager

```
includes/Elementor/Elementor_Manager.php
```

---

### 📦 Add Widget

1. Create file:

```
includes/Elementor/Widgets/My_Widget.php
```

Option: Widget declares required plugins

```
namespace ThemeJunction\Cosmia\Elementor\Widgets;

use Elementor\Widget_Base;

class Woo_Product_List extends Widget_Base {
    public $required_plugins = [ 'WooCommerce' ];

    // ...
}
```

2. Follow PSR-4 class naming.

---

### 🎨 Widget Styles & Scripts

Source:

```
assets/src/scss/widgets/my-widget.scss
assets/src/js/widgets/my-widget.js
```

Register in:

```
Elementor_Manager.php
```

---

### 📚 External Libraries

Add inside:

```
assets/lib/
```

Register via:

```php
get_library_styles()
get_library_scripts()
```

---

### 🎛 Widget Dependencies

```php
public function get_style_depends() {
  return ['tjn-frontend', 'tjn-my-widget'];
}

public function get_script_depends() {
  return ['tjn-frontend', 'tjn-my-widget'];
}
```

---

### 🧱 Multiple Layouts (Skins)

```php
protected function render() {
  $settings = $this->get_settings_for_display();

  $tjn_design_style = (!empty($settings['tjn_design_style']) && $settings['tjn_design_style'] > 0) ? $settings['tjn_design_style'] : 1;

  include dirname(__FILE__) . '/styles/accordion/style-' . $tjn_design_style . '.php';
}
```

---

## 🔄 Development Workflow

| Task              | Command           |
| ----------------- | ----------------- |
| Start dev watcher | `npm run dev`     |
| Build production  | `npm run build`   |
| Create ZIP        | `npm run release` |

⚠️ After adding new SCSS/JS files, rerun:

```bash
npm run dev
```

---

## 📦 Release Build

Generate production-ready ZIP:

```bash
npm run release
```

---

## 🧪 Debug & Testing

Enable debugging in `wp-config.php`:

```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
```

---

## ✅ Environment Validation

The plugin automatically checks:

- PHP version
- WordPress version
- Elementor version

---
