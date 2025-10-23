create database Bookstore;
use Bookstore;
create table Authors (
author_id int auto_increment primary key ,
name varchar(100) not null,
contry varchar(50)
);
create table Books(
book_id int auto_increment primary key,
title varchar(150) not null,
published_year int,
author_id int ,
foreign key (author_id) references Authors (author_id));
describe Authors;

drop database Bookstore;

insert into Authors (name,contry) values ("meryeme","maroc");
select * from Authors;
insert into Books(title,published_year,author_id) values ("Book1",2025,1);



