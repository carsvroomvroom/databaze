drop table if exists osoba;
create table osoba(
    id int primary key auto_increment,
    jmeno varchar(50),
    prijmeni varchar(50),
    vek int

);

insert into osoba (jmeno, prijmeni, vek) values
("Eliska", "Premyslovna", 24),
("Karel", "Ctvrty", 10),
("Jiri", "z Podebrad", 44),
("Franta Pepa", "Jednicka", 86),
("Marije", "Anto", 31),
("Johanka", "Orleanska", 17),
("Rose", "Landry", 27);

select * from osoba;