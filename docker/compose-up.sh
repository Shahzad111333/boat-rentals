#!/usr/bin/env bash

docker-compose up -d --build

MYSQLDATADIR="./docker/mysql/data"

# init
# look for empty data dir in rabbitmq
if [ "$(ls -A $MYSQLDATADIR)" ]; then
    echo "Good. $MYSQLDATADIR is not Empty"
else
    echo "$MYSQLDATADIR is Empty. Restart container."
    docker restart zizoo-mysql
fi
