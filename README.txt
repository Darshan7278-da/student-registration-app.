STUDENT REGISTRATION WEB APP
============================

Included files:
- index.php: Registration form and PHP result page
- style.css: Responsive styling
- script.js: jQuery phone validation and date-of-birth restriction

REQUIREMENTS
------------
A PHP-compatible web server is required. This project does not require a database.
The form displays submitted details but does not permanently save them.

LOCAL RUN (Mac / Windows / Linux)
--------------------------------
Option A: PHP built-in development server
1. Install PHP 8 or later.
2. Open Terminal / Command Prompt in this project folder.
3. Run:
   php -S localhost:8000
4. Open:
   http://localhost:8000

Option B: XAMPP
1. Install XAMPP and start Apache.
2. Copy the entire project folder into XAMPP's htdocs directory.
3. Open:
   http://localhost/student_registration_app/

DEPLOY TO A PHP HOST (cPanel / Hostinger / InfinityFree or similar)
------------------------------------------------------------------
1. Create a hosting account that supports PHP.
2. Open the hosting control panel's File Manager.
3. Open the website's document root, usually public_html or htdocs.
4. Upload the three files: index.php, style.css, script.js.
   Keep all three in the same directory.
5. Make sure the homepage is named exactly index.php.
6. Visit your hosting domain and test the form.

IMPORTANT
---------
- Do not rename files with extra numbers or parentheses.
- Static-only hosting such as GitHub Pages does not execute PHP.
- If deploying to Vercel, this project needs a configured PHP runtime/serverless setup;
  simply uploading these files will not make PHP work.
- The registration details are not stored in a database or file.
