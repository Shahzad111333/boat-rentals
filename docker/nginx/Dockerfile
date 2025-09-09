FROM nginx:latest

COPY symfony.conf /etc/nginx/conf.d/symfony.conf

RUN rm -rf /etc/nginx/conf.d/default.conf

WORKDIR /srv/zizoo

EXPOSE 80 443

CMD ["nginx", "-g", "daemon off;"]

