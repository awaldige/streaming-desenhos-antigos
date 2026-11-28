FROM php:8.2-apache

# Instala a extensão MySQLi que seu código precisa
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Copia os arquivos do seu projeto para dentro do servidor
COPY . /var/www/html/

# Ajusta permissões
RUN chown -R www-data:www-data /var/www/html/
RUN groupadd --gid 1000 render-secrets && usermod -a -G render-secrets www-data

EXPOSE 80
