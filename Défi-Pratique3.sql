use bookstore;

select * from authors;

SELECT b.title, a.name, a.contry FROM books b
INNER JOIN authors a
ON b.author_id = a.author_id;

select a.name , count(b.author_id) as BookCOunt from authors a
left join books b
on a.author_id = b.author_id
group by a.author_id , a.name;

select a.name , count(b.author_id) as BookCount from authors a
inner join books b
on a.author_id = b.author_id
group by a.name , a.author_id
having count(b.author_id)>1;

select title, published_year from books
order by published_year ASC
limit 1;

select AVG(published_year) as average_year from books;

select contry , count(*) as total_authors from authors
group by contry;



    
