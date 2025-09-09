Boat Task
==============

## Docker Installation

1. clone repository
2. create docker-compose.yml file based on docker-compose.yml.dist
3. set environment parameters for **mysql** and **php** in docker-compose.yml
4. `docker/compose-up.sh`
5. `docker exec -it --user=www-data zizoo-php /bin/bash`
6. `make install`

## Hints

* [Docker installation for Windows](https://docs.docker.com/docker-for-windows/)

* MYSQL environment parameters:
    * MYSQL_USER: [user] (if want to use root user remove this line)
    * MYSQL_PASSWORD: [pass]

* PHP environment parameters:
    * PHP_UID: [uid]
    * PHP_GID: [gid]

## Usage

* Task is reachable at `127.0.0.1:8080`. Use port defined in your docker-compose.yml

* Stop containers with `docker/compose-down.sh`
* Start containers with `docker/compose-up.sh`

