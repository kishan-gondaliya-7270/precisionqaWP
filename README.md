# PrecisionQA

A comprehensive WordPress testing utility for developers and QA testers. Create forms, manage custom post types, embed content, and automate testing workflows. Part of the [PrecisionQA testing ecosystem](https://precisionqa-ai.onrender.com/landing).

## Why this plugin exists

Modern WordPress QA needs repeatable tools to seed data, generate realistic forms, and quickly embed content for end‑to‑end testing. PrecisionQA was created to:

- Reduce setup time during test cycles by automating common admin tasks
- Standardize test data generation across teams and projects
- Enable performance experiments by bulk‑creating content with embedded forms
- Provide a safe, scoped UI that works even when Gravity Forms is not installed (CPT utilities still function)

If you often “prep” environments before testing, this plugin eliminates the repetitive work and keeps your process consistent.

## Description

PrecisionQA is a powerful testing utility plugin designed for WordPress developers, QA testers, and content creators who need to:

- **Automate Form Creation**: Generate various types of forms with predefined field configurations (including Gravity Forms)
- **Manage Custom Post Types**: Create and manage custom post types dynamically
- **Embed Content in Posts**: Easily embed forms and content into existing or new posts/pages
- **Performance Testing**: Bulk embed content for load testing and performance evaluation
- **Testing Workflows**: Streamline development and QA testing processes

## Features

### 🚀 Form Automation
- **Standard Fields Form**: Basic contact form with name, email, phone, and message fields
- **Advanced Fields Form**: Comprehensive form with address, date, and file upload fields
- **Post Fields Form**: Form designed for post creation with title, content, and category fields
- **Pricing Fields Form**: E-commerce form with quantity, price, and calculation fields
- **Multipage Form**: Multi-step form with pagination
- **Conditional Forms**: Various conditional logic forms for different field types
- **Gravity Forms Integration**: Seamless compatibility with Gravity Forms plugin

### 📝 Custom Post Type Management
- **Dynamic CPT Registration**: Create custom post types on-the-fly
- **Test Post Generation**: Automatically generate test posts for any post type
- **Persistent Storage**: CPT registrations persist across plugin updates
- **Full WordPress Integration**: Proper labels, capabilities, and REST API support

### 🔗 Content Embedding
- **Single Post Embedding**: Embed forms and content into existing posts or pages
- **New Post Creation**: Create new posts with embedded content
- **Bulk Operations**: Embed content into multiple posts simultaneously
- **Content Removal**: Remove embedded content from posts when needed

### 🛡️ Security & Standards
- **WordPress Coding Standards**: Follows official WordPress coding guidelines
- **Security Best Practices**: Nonce verification, capability checks, input sanitization
- **Proper Error Handling**: Comprehensive error logging and user feedback
- **Internationalization**: Ready for translation and localization

## Requirements

- **WordPress**: 5.0 or higher
- **PHP**: 7.4 or higher
- **Gravity Forms**: Only required for form automation and embedding features (optional)
- **User Capability**: `manage_options` (Administrator)

## Installation

1. Clone the repository
   ```bash
   git clone https://github.com/kishan-gondaliya-7270/precisionqaWP.git
   cd precisionqaWP
   ```
2. Build a clean ZIP (Node/npm required)
   ```bash
   npm run build:zip
   ```
   This generates `precisionqa.zip` in the repository root.
3. Upload in WordPress:
   - Go to **Plugins > Add New > Upload Plugin**
   - Select `precisionqa.zip` and click **Install Now**, then **Activate**

Alternative (no Node): create the ZIP manually
```bash
rm -f precisionqa.zip && zip -r precisionqa.zip . -x "*.git*" ".github/*" "node_modules/*" "*.DS_Store" "*.log" "**/.cursor/**" "**/.vscode/**" "package.json" "package-lock.json" "composer.*" "phpcs.xml*" ".editorconfig" ".gitattributes"
```

## Usage

### Accessing the Plugin
After activation, you'll find a new menu item **"PrecisionQA"** in your WordPress admin sidebar.

### Creating Gravity Forms
1. Navigate to **PrecisionQA**
2. In the **Gravity Forms Automation** section, click any of the form creation buttons
3. Forms will be created automatically with predefined configurations
4. Use the generated forms in your posts or pages

### Managing Custom Post Types
1. In the **Custom Post Type Operations** section, enter a name for your new CPT
2. Click **Create Custom Post Type**
3. Use the dropdown to select existing post types and generate test posts
4. Your custom post types will appear in the WordPress admin menu

### Embedding Forms
1. In the **Form Embedding** section, select a Gravity Form from the dropdown
2. Choose to either:
   - Select an existing post to embed the form into, or
   - Enter a new post title to create a post with the embedded form
3. Click **Embed Form** to complete the process

<!-- Development docs intentionally omitted in README to keep it concise. -->

## Changelog

### Version 0.0.1
- Initial release of PrecisionQA WordPress plugin
- Enhanced admin interface
- Form automation and creation capabilities
- Custom Post Type management
- Content embedding functionality
- Gravity Forms integration

## Support

For support, feature requests, or bug reports:

1. **GitHub Issues**: Create an issue in the plugin repository
2. **WordPress.org**: Use the plugin support forum
3. **Documentation**: Check the plugin documentation

### Request new utilities/features

Have a utility you repeatedly need during QA? Open a GitHub issue with the label `feature-request` and include:

- What the utility should do (1–2 sentences)
- When in your workflow you’d use it (before/after which step)
- Any inputs/outputs or settings you’d expect

We’ll prioritize small, high‑impact utilities first (e.g., seed X posts with taxonomy Y; generate Z forms with preset confirmations; purge embedded blocks from selected posts).

## Contributing

We welcome contributions! Please:

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This plugin is licensed under the GPL v2 or later.

## Credits

- **Developer**: [Kishan](https://profiles.wordpress.org/kishu7270)
- **PrecisionQA Ecosystem**: Part of the [PrecisionQA AI testing platform](https://precisionqa-ai.onrender.com/landing)
- **Gravity Forms**: Compatible with Gravity Forms plugin
- **Community**: Built with feedback from the WordPress community
