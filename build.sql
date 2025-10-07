--locations
CREATE TABLE locations (
    location_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    city VARCHAR(75),
    state VARCHAR(35),
    address VARCHAR(250),
    zip VARCHAR(10)
);

--categories
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL
);

--menu
CREATE TABLE menu_items (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(5,2),
    category_id INT,
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
);

--linking
CREATE TABLE location_menu (
    location_id INT,
    item_id INT,
    PRIMARY KEY (location_id, item_id),
    FOREIGN KEY (location_id) REFERENCES locations(location_id),
    FOREIGN KEY (item_id) REFERENCES menu_items(item_id)
);

--insert locations
INSERT INTO locations (name, city, state, address, zip)
VALUES 
('Martin''s Mexican', 'Bloomington', 'IN', '2004 N College Ave', '47401'),
('Martin''s Mexican', 'Fort Wayne', 'IN', '10107 Red Oak Court', '46804');

--insert categories
INSERT INTO categories (category_name)
VALUES
('Appetizers'),
('Entrees'),
('Sides'),
('Drinks');

--insert menu items
INSERT INTO menu_items (item_name, description, price, category_id)
VALUES
('Chips and Salsa', 'Homemade tortilla chips with homemade salsa', 4.50, 1),
('Queso', 'Homemade queso with cilantro', 6.00, 1),
('3 Enchiladas', 'Three Enchiladas with your choice of ground beef or shredded chicken', 9.50, 2),
('Chimichanga', 'Your choice of ground beef or chicken, served with queso on top', 12.00, 2),
('Mexican Rice', 'Homemade rice served with our house spices', 3.00, 3),
('Refried Beans', 'Mexican beans served with cheese on top', 3.50, 3),
('Margarita', 'Margarita, you can upgrade to flavored margaritas with the option of strawberry or berry for an additional charge', 2.50, 4),
('Agua Fresca', 'A drink with fresh fruit that is very refreshing', 2.75, 4);

--link menu items to locations
INSERT INTO location_menu (location_id, item_id)
VALUES
(1, 1), (1, 2), (1, 3), (1, 5), (1, 7),
(2, 2), (2, 3), (2, 4), (2, 6), (2, 8);

