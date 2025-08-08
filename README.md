# Upcoming Events – WordPress Plugin

A custom Gutenberg block plugin that displays upcoming events inside WordPress pages or posts.

---

## 📌 Steps We Followed

### 1. Plugin Setup
1. Created plugin folder inside `wp-content/plugins/`:
2. Created main files:
- `upcoming-events.php` (plugin entry file)
- `block.json` (block metadata)
- `index.js` (block editor script)
- `index.css` (editor styles)
- `style-index.css` (frontend styles)
- `view.js` (frontend block script)

---

### 2. NPM & Build Setup
We used **@wordpress/scripts** for block development.

```bash
# Initialize NPM in plugin folder
npm init -y

# Install WordPress block development scripts
npm install @wordpress/scripts --save-dev
"scripts": {
  "start": "wp-scripts start",
  "build": "wp-scripts build"
}
```
## Created block.json:
```
{
  "$schema": "https://schemas.wp.org/trunk/block.json",
  "apiVersion": 3,
  "name": "create-block/upcoming-events",
  "version": "0.1.0",
  "title": "Upcoming Events",
  "category": "widgets",
  "icon": "smiley",
  "description": "A block to display upcoming events.",
  "supports": { "html": false },
  "editorScript": "file:./index.js",
  "editorStyle": "file:./index.css",
  "style": "file:./style-index.css",
  "viewScript": "file:./view.js"
}
```
🛠 Problems We Faced & Solutions
Problem 1: Block not appearing in Gutenberg
Reason: npm run build was not executed after editing block files.
Solution: Run:

bash
Copy
Edit
npm run build
Problem 2: Extra WordPress core files getting pushed to GitHub
Reason: Git was initialized in wp-content without .gitignore.
Solution: Added .gitignore in plugin folder to ignore node_modules/, WordPress core, uploads, and cache.


Problem 3: Node.js version mismatch
Reason: @wordpress/scripts required newer Node version.
Solution: Installed latest Node.js LTS from nodejs.org.



---


If you want, I can also **add screenshots** of the block in WordPress editor and on frontend into this README so it looks professional when someone opens your GitHub repo.  
That will make it look like a polished open-source plugin.


