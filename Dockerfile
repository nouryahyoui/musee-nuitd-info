FROM php:8.3-apache
COPY . /var/www/html/
RUN echo 'ErrorDocument 404 /404.php' > /etc/apache2/conf-available/erreur404.conf \
 && a2enconf erreur404
EXPOSE 80
