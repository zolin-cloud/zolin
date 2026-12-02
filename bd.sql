SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS order_items;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE categories (
id int NOT NULL AUTO_INCREMENT,
name varchar(255) NOT NULL,
PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categories (id, name) VALUES
(1, 'Салаты'), (2, 'Супы'), (3, 'Напитки'), (4, 'Десерты'), (5, 'Завтраки');

CREATE TABLE products (
id int NOT NULL AUTO_INCREMENT,
name varchar(255) NOT NULL,
price decimal(10,2) NOT NULL,
description text,
image varchar(255) DEFAULT 'Group.svg',
category_id int DEFAULT NULL,
PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO products (id, name, price, description, image, category_id) VALUES
(1, 'Зеленый салат', '450.00', 'Свежие овощи, авокадо, шпинат и фирменная заправка.', 'Green Saladjpg.jpg', 1),
(2, 'Салат с говядиной', '650.00', 'Нежный ростбиф, свежая зелень, черри и соус.', 'Beef Saladjpg.jpg', 1),
(3, 'Ореховый салат', '500.00', 'Хрустящие овощи, грецкий орех, медовая заправка.', 'Nut Saladjpg.jpg', 1),
(4, 'Тыквенный крем-суп', '350.00', 'Бархатистый суп с тыквой и семечками.', 'tikveny-sup.png', 2),
(5, 'Куриный бульон', '300.00', 'Домашний бульон с лапшой и зеленью.', 'kurinu-bulion.png', 2),
(6, 'Грибной суп', '380.00', 'Ароматный суп из белых грибов.', 'grib-sup.jpg', 2),
(7, 'Апельсиновый сок', '250.00', 'Свежевыжатый сок из спелых апельсинов.', 'apelsin.png', 3),
(8, 'Ягодный смузи', '320.00', 'Малина, черника, банан и натуральный йогурт.', 'yagodny.png', 3),
(9, 'Зеленый чай', '150.00', 'Освежающий чай с жасмином.', 'green chai.png', 3),
(10, 'Чизкейк', '400.00', 'Классический нежный чизкейк с ягодами.', 'chuzkeyk.png', 4),
(11, 'Шоколадный брауни', '350.00', 'Теплый шоколадный пирог с мороженым.', 'b rayni.png', 4),
(12, 'Фруктовая нарезка', '300.00', 'Свежие сезонные фрукты.', 'frukti.jpg', 4),
(13, 'Овсяная каша', '250.00', 'С ягодами и медом.', 'kasha.jpg', 5),
(14, 'Омлет с овощами', '300.00', 'Пышный омлет с томатами и шпинатом.', 'omlet.jpg', 5),
(15, 'Сырники', '350.00', 'Со сметаной и домашним вареньем.', 'sirniki.png', 5);

CREATE TABLE orders (
order_id int NOT NULL AUTO_INCREMENT,
username varchar(255) NOT NULL,
total_amount decimal(10,2) NOT NULL,
address varchar(255) NOT NULL,
phone varchar(50) NOT NULL,
payment_method varchar(50) NOT NULL,
status varchar(50) DEFAULT 'новый',
created_at timestamp DEFAULT CURRENT_TIMESTAMP,
PRIMARY KEY (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE order_items (
item_id int NOT NULL AUTO_INCREMENT,
order_id int NOT NULL,
product_id int NOT NULL,
quantity int NOT NULL,
price decimal(10,2) NOT NULL,
PRIMARY KEY (item_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;