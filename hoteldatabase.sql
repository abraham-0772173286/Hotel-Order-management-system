create database Hotel;
use Hotel;
create table departments(
id int PRIMARY KEY,
name VARCHAR(255) NOT NULL
);
create table Stuff(
id int primary key auto_increment,
position varchar(50) not null,
first_name varchar(255) NOT NULL,
middle_name varchar(255) DEFAULT NULL,
last_name varchar(255) NOT NULL,
gender INT DEFAULT 1,
hire_date DATE NOT NULL,
email VARCHAR(255),
salary DOUBLE NOT NULL,
contact varchar(10),
department_ID int,
FOREIGN KEY (department_id) REFERENCES departments(id)
);
create table menu(
id int PRIMARY KEY auto_increment,
meal_name VARCHAR(255) NOT NULL,
description VARCHAR(255),
category VARCHAR(255),
price double,
availability int default 1
);
create table customer(
id int auto_increment primary key,
first_nmae varchar(255),
middle_name varchar(255),
Last_name varchar(255),
contact varchar(255),
email varchar(255)
);
create table orders(
id int auto_increment primary key,
order_date date default (current_date()),
status int default 1,
total_amount decimal(10,2),
stuff_id int,
customer_id int,
FOREIGN KEY (stuff_id) REFERENCES stuff(id),
FOREIGN KEY (customer_id) references customer(id)
);
ALTER table menu modify column price decimal(10,2);
ALTER TABLE stuff modify column salary decimal(10,2);
CREATE table order_details(
id int auto_increment PRIMARY KEY,
order_id int,
menu_id int,
quantity int not null,
price decimal(10,2),
total decimal(10,2),
foreign key (order_id) references orders(id),
foreign key (menu_id) references menu(id)
);
create table payments(
id int primary key auto_increment,
order_id int,
payment_method varchar(25),
status int default 1,
amount_paid decimal(10,2),
balance decimal(10,2),
payment_date date default(current_date()),
foreign key (order_id) references orders(id)
);
CREATE TABLE order_type(
id int auto_increment primary key,
type ENUM('dine_in','take_away','delivery') default('dine_in'),
customer_id INT,
stuff_id INT,
order_date DATE DEFAULT (CURRENT_DATE),
total_amount DECIMAL(10,2),
order_status ENUM('Pending', 'Preparing', 'Served', 'Completed', 'Cancelled'),

    FOREIGN KEY (customer_id) REFERENCES customer(id),
    FOREIGN KEY (stuff_id) REFERENCES stuff(id)
);
select * from customer;
alter table orders modify column status enum('pending','complete','cancelled');
alter table menu modify column availability enum('available','unavailable') default 'available';
alter table payments modify column payment_method enum('cash','AIRTEL_MONEY','MOMO_PAY','VISA') default 'cash';
alter table stuff modify column gender enum('male','female');