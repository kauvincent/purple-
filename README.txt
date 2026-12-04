HOW TO RUN
On your computer: open a terminal in this folder and run
    php -S localhost:8000
then visit http://localhost:8000
With XAMPP: copy this folder into htdocs and visit http://localhost/fintech-site
Online: upload the folder contents to public_html. Needs PHP 8.0 or newer.

EDITING
config.php        name, tagline, contacts, services
about.php         About page text
assets/style.css  colours (top of the file)

MESSAGES
Contact form messages are saved in data/messages.php (open it in a text editor).
The data folder must be writable by PHP. The form does not send email.
