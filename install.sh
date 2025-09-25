#!/bin/bash

# Roundcube Installation Script
# This script automates the installation process for Roundcube Webmail

echo "Roundcube Webmail Installation Script"
echo "====================================="

# Check if running on Windows (WSL) or Linux
if [[ "$OSTYPE" == "msys" ]] || [[ "$OSTYPE" == "win32" ]]; then
    IS_WINDOWS=1
    echo "Detected Windows environment"
else
    IS_WINDOWS=0
    echo "Detected Linux/Unix environment"
fi

# Install PHP dependencies using composer
echo "Installing PHP dependencies..."
if [ -f "composer.phar" ]; then
    php composer.phar install --no-dev
else
    composer install --no-dev
fi

if [ $? -ne 0 ]; then
    echo "Error: Failed to install PHP dependencies"
    exit 1
fi

echo "PHP dependencies installed successfully"

# Install JavaScript dependencies
echo "Installing JavaScript dependencies..."
if [ -f "bin/install-jsdeps.sh" ]; then
    ./bin/install-jsdeps.sh
    if [ $? -ne 0 ]; then
        echo "Warning: Failed to install JavaScript dependencies"
    else
        echo "JavaScript dependencies installed successfully"
    fi
fi

# Set permissions
echo "Setting directory permissions..."
chmod 777 temp/
chmod 777 logs/

if [ $IS_WINDOWS -eq 1 ]; then
    # On Windows, we might need to use different approach
    echo "Note: Please ensure temp/ and logs/ directories are writable by the web server"
else
    # Try to set proper ownership
    if [ -n "$SUDO_USER" ]; then
        chown -R $SUDO_USER:$SUDO_USER temp/ logs/
    fi
fi

echo "Directory permissions set"

# Initialize database
echo "Initializing database..."
php SQL/init_db.php

if [ $? -ne 0 ]; then
    echo "Error: Failed to initialize database"
    exit 1
fi

echo "Database initialized successfully"

# Check configuration
if [ ! -f "config/config.inc.php" ]; then
    echo "Creating configuration file from sample..."
    cp config/config.inc.php.sample config/config.inc.php
    
    # Update database configuration
    sed -i "s/mysql:\/\/roundcube:pass@localhost\/roundcubemail/mysql:\/\/root:root@localhost\/roundcubemail/" config/config.inc.php
fi

echo "Configuration file ready"

# Compile CSS for Elastic skin (if needed)
if [ -d "skins/elastic" ]; then
    echo "Compiling CSS for Elastic skin..."
    cd skins/elastic
    if command -v lessc &> /dev/null; then
        lessc --clean-css="--s1 --advanced" styles/styles.less > styles/styles.min.css
        lessc --clean-css="--s1 --advanced" styles/print.less > styles/print.min.css
        lessc --clean-css="--s1 --advanced" styles/embed.less > styles/embed.min.css
        echo "CSS compiled successfully"
    else
        echo "Warning: lessc not found, skipping CSS compilation"
        echo "Please install lessc (npm install -g less) and compile CSS manually"
    fi
    cd ../..
fi

echo ""
echo "Installation completed successfully!"
echo ""
echo "Next steps:"
echo "1. Make sure your web server is configured to serve the Roundcube directory"
echo "2. Point your browser to http://your-server/installer/ to complete the installation"
echo "3. After installation, remove the installer directory for security"
echo "4. For 163/126 email support, the IMAP ID plugin is already enabled"
echo ""