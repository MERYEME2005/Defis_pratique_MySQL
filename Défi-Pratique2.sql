use bookstore;

insert into authors (name,contry) values
("J.K","Rowling(UK)"),
("GeorgeR.R.","Martin(USA)"),
("Haruki Murakami","Japan");

insert into books (title,published_year,author_id) values 
("harry pooter and the philosopher's Stone","1997",3),
("A game of thrones","1996",4),
("Kafka on the shore","2002",5),
("Norwegian Wood","1987",5);

select * from authors;
select * from books;

select title from books where published_year > 1990 ;

SELECT * FROM books INNER JOIN authors ON books.author_id = authors.author_id
WHERE authors.name = "Haruki Murakami";

SET SQL_SAFE_UPDATES = 0;

update books 
set published_year = "1989" where title = "Norwegian Wood";

update authors
set contry= "Rowling(United Kingdom)" where name ="J.K";

delete from books where title = "Kafka on the shore";

delete from books where author_id = 4 ;
delete from authors where name = "GeorgeR.R.";



