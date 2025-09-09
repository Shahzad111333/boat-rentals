#!/usr/bin/env bash

docker-compose down -v --rmi local --remove-orphans

rm -fr docker/mysql/data
