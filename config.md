# Configuration

## MySQL installation

```shell
sudo apt install mysql-client-core-8.0
sudo apt-get install mysql-server
```

After installation to access MySQL:

```shell
mysql -u root -p
```

[Mysql user configuration](https://stackoverflow.com/a/56196135)

## Database creation

Edit blog_forteroche.sql then add:

```sql

CREATE DATABASE IF NOT EXISTS blog_forteroche;

USE blog_forteroche;
```

Finally run the command:

```shell
mysql blog_forteroche < blog_forteroche.sql
```

### Database export

Export the database in a format that "should" be compatible with most database vendors.

```shell
mysqldump --skip-create-options --compatible=ansi --skip-extended-insert --compact --single-transaction -h localhost -u root  blog_forteroche > ./database/backupdb_$(date +%s).sql
```

An alternative would be using the [mysql2sqlite](https://github.com/ww9/mysql2sqlite) online tool in case the solution above fails.

## PHP MySQL extension

```shell
sudo apt install php-mysql
```

mysqldump --skip-create-options --compatible=ansi --skip-extended-insert --compact --single-transaction -h localhost -u root  blog_forteroche > ./database/localdb.txt