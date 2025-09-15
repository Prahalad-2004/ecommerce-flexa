FROM php:8.2-apache

# Install required PHP extensions (add more as needed)
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Set working directory
WORKDIR /var/www/html

# Copy project files
COPY . /var/www/html/

# Set permissions (optional, for uploads)
RUN chown -R www-data:www-data /var/www/html/uploads

# Expose port 10000 for Render
EXPOSE 10000

# Change Apache to listen on port 10000
RUN sed -i 's/80/10000/g' /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf

# Start Apache in the foreground
CMD ["apache2-foreground"]
