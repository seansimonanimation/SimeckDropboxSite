# dropbox.simeck.com


Setup guide

1) Install prereqs
sudo apt-get remove php*
sudo apt update && sudo apt install -y nginx composer php8.3 php8.3-mysql php8.3-intl php8.3-mbstring php8.3-curl php8.3-xml php8.3-zip php8.3-gd

2) Clone Repo
3) cd into your directory
4) run git submodule update --init --recursive --progress
5) run composer install
6) Set up your db, run the schema.sql
7) Purchase your dbconfig.php or create your own. Install it in the directory above your install dir.
8) set up your nginx. Make sure to enable SSL. If you need to create a self-signed cert for your dev device, use this.

openssl req -x509 -nodes -days 365 -newkey rsa:2048 -keyout /etc/ssl/private/local-selfsigned.key -out /etc/ssl/certs/local-selfsigned.crt -subj "/CN=localhost"

9) Modify your php.ini to allow large file uploads.

--to be continued?--