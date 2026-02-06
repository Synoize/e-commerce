-- Sample data for e-commerce site

-- Insert admin user
INSERT INTO admin (username, password) VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- password: password

-- Insert categories
INSERT INTO categories (name) VALUES ('Men'), ('Women'), ('Kids'), ('Accessories');

-- Insert products
INSERT INTO products (name, price, description, category_id, image) VALUES
('T-Shirt', 20.00, 'Comfortable cotton t-shirt', 1, 'tshirt.jpg'),
('Jeans', 50.00, 'Classic blue jeans', 1, 'jeans.jpg'),
('Dress', 40.00, 'Elegant summer dress', 2, 'dress.jpg'),
('Sneakers', 80.00, 'Comfortable running shoes', 3, 'sneakers.jpg'),
('Watch', 100.00, 'Stylish wrist watch', 4, 'watch.jpg');

-- Insert sample user
INSERT INTO users (name, email, password) VALUES ('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- password: password
