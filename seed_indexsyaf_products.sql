-- Seed products for indexsyaf
-- Run these INSERT statements against the `dessertbloom_db` database.
-- Items: Cakes, Pastries, Drinks (includes image_url and short description)

INSERT INTO `products` (`name`, `category`, `price`, `unit`, `image_url`, `description`, `is_preorder`, `has_temp_opt`) VALUES
('🍰 Pandan Gula Melaka', 'cake', 18.00, 'slice', 'https://bakeavenue.com/cdn/shop/products/Pandan_Gula_Melaka_Cake2_1024x1024.jpg?v=1571608858', 'Fragrant pandan sponge layered with rich gula melaka syrup.', 0, 0),
('🍰 Strawberry Mochi', 'cake', 16.00, 'slice', 'https://shoppertise-eats-prod.s3.ap-southeast-1.amazonaws.com/KLCG/menu/Mochi+Fraisier+copy.webp', 'Light sponge with strawberry and chewy mochi coating.', 0, 0),
('🍰 Basque Burnt Cheese', 'cake', 20.00, 'slice', 'https://imgrepo.eatsventure.asia/KLCG/menu/The-Basque-1736259787.jpg', 'Creamy, caramelized Basque-style burnt cheesecake.', 0, 0),
('🍰 Raspberry Mousse', 'cake', 18.00, 'slice', 'https://imgrepo.eatsventure.asia/KLCG/menu/Raspberry-Mousse-1763349681.jpg', 'Delicate raspberry mousse with light sponge base.', 0, 0),
('🍰 Yuri Matcha Cake', 'cake', 19.00, 'slice', 'https://shoppertise-eats-prod.s3.ap-southeast-1.amazonaws.com/KLCG/menu/Yuri+Matcha+copy.webp', 'Matcha layer cake with mellow cream finish.', 0, 0),
('🍰 Chocolate Fudge', 'cake', 17.00, 'slice', 'https://shoppertise-eats-prod.s3.ap-southeast-1.amazonaws.com/KLCG/menu/Chocolate+Fudge+copy.webp', 'Rich fudgy chocolate cake for chocoholics.', 0, 0),

('🥐 Exotic Berries Danish', 'pastry', 8.00, 'pc', 'https://imgrepo.eatsventure.asia/KLCG/menu/Exotic-Berries-Danish-1763350009.jpg', 'Flaky danish topped with a selection of exotic berries.', 0, 0),
('🥐 Portuguese Egg Tart', 'pastry', 4.00, 'pc', 'https://thewoksoflife.com/wp-content/uploads/2019/03/portuguese-custard-tarts-3-599x599.jpg', 'Classic Portuguese custard tart with crisp shell.', 0, 0),
('🥐 Pain au Chocolat', 'pastry', 5.50, 'pc', 'https://imgrepo.eatsventure.asia/KLCG/menu/Pain-Au-Chocolat-1745395967.jpg', 'Buttery croissant layered with chocolate batons.', 0, 0),
('🥐 Pistachio Praline Tart', 'pastry', 9.00, 'pc', 'https://imgrepo.eatsventure.asia/KLCG/menu/Pistachio-Praline-Tart-PETIT-1737347771.png', 'Crunchy praline with pistachio cream.', 0, 0),
('🥐 Butter Croissant', 'pastry', 4.50, 'pc', 'https://imgrepo.eatsventure.asia/KLCG/menu/Buttered-Croissant-1737348101.jpg', 'Classic flaky butter croissant, golden and crisp.', 0, 0),

('☕ Caramel Macchiato', 'drink', 12.00, 'cup', 'https://imgrepo.eatsventure.asia/KLCG/menu/WHITE--1736096716.jpg', 'Vanilla-carved espresso with caramel drizzle.', 0, 0),
('☕ Spanish Latte', 'drink', 11.00, 'cup', 'https://imgrepo.eatsventure.asia/KLCG/menu/Spanish-Latte-1761363344.jpg', 'Creamy condensed milk latte with espresso.', 0, 0),
('☕ Valrhona Mocha', 'drink', 13.00, 'cup', 'https://imgrepo.eatsventure.asia/KLCG/menu/Valrhona-Mocha-Mont-Blanc-1751768939.png', 'Premium Valrhona chocolate mocha.', 0, 0),
('☕ Signature Hot Choco', 'drink', 10.00, 'cup', 'https://imgrepo.eatsventure.asia/KLCG/menu/KLCGs-Signature-Hot-Chocolate-1748532996.png', 'Rich and velvety signature hot chocolate.', 0, 0),
('☕ Ajisai Fraisier Latte', 'drink', 13.50, 'cup', 'https://imgrepo.eatsventure.asia/KLCG/menu/Ajisai-Fraisier-Latte-1746005828.jpg', 'Floral fraisier-infused latte.', 0, 0),
('☕ Matcha Strawberry', 'drink', 12.50, 'cup', 'https://th.bing.com/th/id/OIP.kG213u66r8TA5buvX0iX8gHaJQ?w=204&h=255&c=7&r=0&o=7&dpr=1.5&pid=1.7&rm=3', 'Creamy matcha with strawberry swirl.', 0, 0);

-- End of seed
