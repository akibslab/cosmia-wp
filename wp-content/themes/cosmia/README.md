# TJN Cosmia Theme

A professional WordPress cosmia theme built for ThemeForest-ready development. This theme provides a clean, scalable architecture with modern best practices, Elementor compatibility, and modular structure.

---

## 🚀 Getting Started

### 1. Clone the Repository

```bash
git clone https://github.com/securesofts/tjn-theme-cosmia.git
```

Or download the ZIP and extract into your WordPress `/wp-content/themes/` directory.

---

**Rename the folder to your new theme slug.**

Example:

```text
my-premium-theme/
```

---

## ⚙️ Required Setup Before Development

Before using this cosmia theme for a new project, you **must update the following items**:

### 2. Theme Details

Update in `style.css`:

- **Theme Name** → Replace `Cosmia` (case-sensitive)
- **Theme URI** → Add your project URL
- **Description** → Update based on project

---

### 3. Theme Name (Case Sensitive)

Replace all instances of:

```text
Cosmia
```

With your theme name (case-sensitive).

---

### 4. Text Domain (Case Sensitive)

Replace all instances of:

```text
cosmia
```

With your theme textdomain (lowercase).

---

### 5. Screenshot

Replace:

```text
screenshot.png
```

With your theme preview image (recommended size: 1200x900).

---

### 6. SCSS Directory

You can remove after modify:

```text
assets/scss/
```

---

### 7. Remove Development Files

Before packaging your theme, remove the following:

```text
.git
.gitignore
.vscode
README.md
```

---

### 8. Generate Translation File (.pot)

After updating Theme Name & Text Domain:

1. Delete existing `.pot` file
2. Generate a new `.pot` file using:
   - Loco Translate (plugin)

---

## 🧱 Theme Structure

```
tjn-cosmia-theme/
│
├── assets/
│   ├── css/
│   ├── js/
│   ├── images/
│   ├── fonts/
│   └── scss/
│
├── inc/
│   ├── blocks.php
│   ├── enqueue.php
│   ├── filters.php
│   ├── helpers.php
│   ├── hooks.php
│   ├── loader.php
│   ├── setup.php
│   ├── template-tags.php
│   ├── widgets.php
│   │
│   ├── admin/
│   │   ├── views/
│   │   ├── class-admin.php
│   │   └── enqueue-admin.php
│   │
│   ├── integrations/
│   │   └── jetpack.php
│   │
│   └── vendors/
│       ├── class-navwalker.php
│       ├── class-tgm-plugin-activation.php
│       └── required-plugins.php
│
├── template-parts/
│   ├── blog/
│   ├── layout/
│   │   └── content-main.php
│   ├── content-none.php
│   ├── content-page.php
│   ├── content.php
│   ├── footer.php
│   └── header.php
│
├── languages/
├── 404.php
├── archive.php
├── comments.php
├── footer.php
├── functions.php
├── header.php
├── index.php
├── page.php
├── screenshot.png
├── search.php
├── searchform.php
├── sidebar.php
├── single.php
└── style.css
```

---

## 🧩 Architecture Overview

- **Modular Structure** → All logic separated inside `/inc`
- **Loader System** → Centralized file loading via `loader.php`
- **Template Parts** → Reusable UI components
- **Hooks-Based Layout** → Flexible rendering (e.g., `tjn_page_header`)
- **Elementor Compatible** → Uses `elementor_theme_do_location()` fallback

---

## 🎨 Design System

The cosmia theme uses CSS variables for easy customization:

- Typography variables
- Color system (primary, border, background)
- Easily overridden via core/plugin

---

## 🔌 Integrations

- Elementor (Theme Builder support)
- Jetpack (optional)
- TGM Plugin Activation (required plugins)

---

## 🧠 Development Notes

- Use `do_action()` hooks instead of hardcoding layouts
- Keep logic in `/inc`, UI in `/template-parts`
- Avoid modifying core structure — extend via hooks
- Use helper functions from `helpers.php`

---

## 📦 ThemeForest Preparation Checklist

Before submitting:

- [ ] Update theme name & textdomain
- [ ] Optimize assets
- [ ] Remove dev files
- [ ] Generate `.pot` file

---

# 🎨 Theme Licensing Setup Guide

Step-by-step integration guide for adding Envato/ThemeForest license verification to your WordPress theme.

---

## 📁 Theme Side

### 1. 🏗️ Create Base Admin Class

**File:** `/inc/admin/class-{project-name}-base.php`

Create this base class file for shared admin functionality.

---

### 2. ⚙️ Register Base Class in Loader

**File:** `/inc/loader.php`

Add to the admin section loader array:

- `TJN_ADMIN . 'class-{project-name}-base.php'`

---

### 3. 🎛️ Create Main Admin Class

**File:** `/inc/admin/class-admin.php`

#### 3.1 🔗 Add Hooks

Register the following hooks in your constructor or init method:

- `add_shortcode('tjn_license_form', [$this, 'shortcode_license_form'])`
- `add_shortcode('tjn_license_info', [$this, 'shortcode_license_info'])`
- `add_action('admin_notices', [$this, 'cosmia_show_license_notice'], 20)`
- `add_action('admin_bar_menu', [$this, 'cosmia_admin_bar_license_status'], 100)`

#### 3.2 🔑 Core Functions

Implement these license verification functions:

- `is_license_activated()` — Returns boolean license status
- `get_license_response()` — Returns full API response data

#### 3.3 📋 Admin Menu Setup

- Add conditional logic for submenu visibility based on license status
- Add **License** submenu page under theme admin menu

#### 3.4 🖥️ Render License Page View

- Render `/inc/admin/views/license.php` for the license management page

#### 3.5 📝 Render License Form Shortcode

- `shortcode_license_form()` — Renders the activation/deactivation form

#### 3.6 ℹ️ Render License Info Shortcode

- `shortcode_license_info()` — Renders current license status display

#### 3.7 🔔 Render Admin Notice

- `cosmia_show_license_notice()` — Renders license status admin notice

#### 3.8 🎯 Render Admin Bar Status

- `cosmia_admin_bar_license_status()` — Adds license indicator to WordPress admin bar

---

### 4. 🚀 Get Started Page

**File:** `/inc/admin/views/get-started.php`

- Add shortcode: `[tjn_license_form]`

---

### 5. 🧭 Admin Header Navigation

**File:** `/inc/admin/views/header.php`

- Add conditional **License** tab
- Implement full tab visibility conditions based on license activation state

---

### 6. 🔌 Required Plugins (TGM)

**File:** `/inc/vendors/required-plugins.php`

- Add action hook: `tjn_license_required_notice`
- Render the hook callback for license-gated plugin installation

---

## 🔧 Plugin Side

### 1. 🎨 Theme Options Configuration

**File:** `/includes/Option/Theme_Options.php`

- Configure `menu_type` settings for license integration

---

### 2. 📥 Demo Importer

**File:** `/includes/import/Demo_Importer.php`

- Add action hook: `tjn_hide_ocdi_menu`
- Render the hook callback for license-gated demo import access

---

## 🙌 Credits

Developed by Theme Junction
