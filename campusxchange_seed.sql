USE campusxchange;

-- Demo accounts all use the password: CampusDemo123!
-- These fixed IDs are reserved for this seed dataset.
START TRANSACTION;

INSERT IGNORE INTO users
  (id, name, email, password, role, profile, status, violations, created_at)
VALUES
  (9001, 'Alex Morgan', 'alex.buyer@demo.campus.edu', '$2y$10$XKXPvI266FoLbK4.cIiVq.FOIjxT/jZAWqAwjV9dY0ubCtjjAFm5q', 'buyer',
   '{"student_id":"STU-2026-101","pickup_location":"Main Campus Center"}', 'active', 0, '2026-12-20 09:00:00'),
  (9002, 'Jordan Lee', 'jordan.seller@demo.campus.edu', '$2y$10$XKXPvI266FoLbK4.cIiVq.FOIjxT/jZAWqAwjV9dY0ubCtjjAFm5q', 'seller',
   '{"pickup_location":"Engineering & Technology Hall","item_category":"Electronics & Laptops"}', 'active', 0, '2026-12-20 09:10:00'),
  (9003, 'Riley Chen', 'riley.seller@demo.campus.edu', '$2y$10$XKXPvI266FoLbK4.cIiVq.FOIjxT/jZAWqAwjV9dY0ubCtjjAFm5q', 'seller',
   '{"pickup_location":"Main University Library","item_category":"Textbooks & Course Packs"}', 'active', 0, '2026-12-20 09:20:00'),
  (9004, 'Morgan Patel', 'morgan.moderator@demo.campus.edu', '$2y$10$XKXPvI266FoLbK4.cIiVq.FOIjxT/jZAWqAwjV9dY0ubCtjjAFm5q', 'moderator',
   '{"oversight_division":"Electronics & Tech Hardware"}', 'active', 0, '2026-12-20 09:30:00'),
  (9005, 'Casey Brooks', 'casey.admin@demo.campus.edu', '$2y$10$XKXPvI266FoLbK4.cIiVq.FOIjxT/jZAWqAwjV9dY0ubCtjjAFm5q', 'admin',
   '{}', 'active', 0, '2026-12-20 09:40:00'),
  (9006, 'Taylor Reed', 'taylor.suspended@demo.campus.edu', '$2y$10$XKXPvI266FoLbK4.cIiVq.FOIjxT/jZAWqAwjV9dY0ubCtjjAFm5q', 'buyer',
   '{"student_id":"STU-2026-202","pickup_location":"North Residence Hall"}', 'suspended', 1, '2026-12-20 09:50:00');

INSERT IGNORE INTO listings
  (id, seller_id, title, category, condition_label, price, description, pickup_location, status, verified_by, verified_at, created_at)
VALUES
  (9101, 9002, 'ThinkPad T14 Laptop', 'Laptops & Computers', 'Field Tested', 420.00,
   'Reliable campus laptop with 16 GB RAM, a 512 GB SSD, and a fresh operating-system install.', 'Engineering & Technology Hall',
   'active', 9004, '2026-12-20 11:00:00', '2026-12-20 10:00:00'),
  (9102, 9003, 'TI-84 Plus CE Calculator', 'Calculators & Math', 'Refurbished Core', 85.00,
   'Graphing calculator in good working condition. Includes a charging cable and protective case.', 'Main University Library',
   'sold', 9004, '2026-12-20 11:10:00', '2026-12-20 10:10:00'),
  (9103, 9003, 'Calculus Textbook', 'Calculators & Math', 'Field Tested', 38.50,
   'Used calculus textbook with light highlighting and no missing pages. Available for pickup near the library.', 'Main University Library',
   'pending', NULL, NULL, '2026-12-20 10:20:00'),
  (9104, 9002, 'Wireless Headphones', 'Audio & Accessories', 'Surplus Salvage', 25.00,
   'Older headphones offered for parts. The right ear cup does not produce sound.', 'Engineering & Technology Hall',
   'removed', 9004, '2026-12-20 11:20:00', '2026-12-20 10:30:00'),
  (9111, 9002, 'MacBook Air M1', 'Laptops & Computers', 'Field Tested', 550.00,
   'Lightweight laptop with 8 GB memory and a 256 GB solid-state drive.', 'Student Union Lobby',
   'active', 9004, '2026-12-20 13:00:00', '2026-12-20 12:00:00'),
  (9112, 9003, 'Dell XPS 13 Laptop', 'Laptops & Computers', 'Refurbished Core', 625.00,
   'Compact laptop with a bright display, tested keyboard, and clean installation.', 'Main University Library',
   'active', 9004, '2026-12-20 13:01:00', '2026-12-20 12:01:00'),
  (9113, 9002, 'iPad 9th Generation', 'Tablets & E-Readers', 'Field Tested', 190.00,
   'Tablet suitable for note taking and reading. Includes a protective case.', 'Engineering & Technology Hall',
   'active', 9004, '2026-12-20 13:02:00', '2026-12-20 12:02:00'),
  (9114, 9003, 'Galaxy Tab S8', 'Tablets & E-Readers', 'Refurbished Core', 300.00,
   'Refurbished tablet with a responsive touchscreen and USB-C charging.', 'Main University Library',
   'active', 9004, '2026-12-20 13:03:00', '2026-12-20 12:03:00'),
  (9115, 9002, 'TI-30 Scientific Calculator', 'Calculators & Math', 'Factory Sealed / Calibrated', 18.00,
   'New scientific calculator for coursework, with protective slide cover.', 'Campus Dining Hub',
   'active', 9004, '2026-12-20 13:04:00', '2026-12-20 12:04:00'),
  (9116, 9003, 'Casio Graphing Calculator', 'Calculators & Math', 'Field Tested', 72.00,
   'Graphing calculator with working display and fresh batteries included.', 'North Quad Residential Center',
   'active', 9004, '2026-12-20 13:05:00', '2026-12-20 12:05:00'),
  (9117, 9002, 'Wireless Noise Cancelling Headphones', 'Audio & Accessories', 'Field Tested', 145.00,
   'Over-ear wireless headphones with tested noise cancellation and carrying pouch.', 'Student Union Lobby',
   'active', 9004, '2026-12-20 13:06:00', '2026-12-20 12:06:00'),
  (9118, 9003, 'Portable Bluetooth Speaker', 'Audio & Accessories', 'Refurbished Core', 42.00,
   'Portable speaker with clear sound, Bluetooth pairing, and USB charging.', 'Main University Library',
   'active', 9004, '2026-12-20 13:07:00', '2026-12-20 12:07:00'),
  (9119, 9002, 'Mechanical Keyboard', 'Engineering & Lab Gear', 'Field Tested', 58.00,
   'Compact mechanical keyboard with tactile switches and detachable cable.', 'Engineering & Technology Hall',
   'active', 9004, '2026-12-20 13:08:00', '2026-12-20 12:08:00'),
  (9120, 9003, 'Wireless Ergonomic Mouse', 'Engineering & Lab Gear', 'Factory Sealed / Calibrated', 35.00,
   'Wireless mouse with adjustable sensitivity and a comfortable palm rest.', 'Campus Dining Hub',
   'active', 9004, '2026-12-20 13:09:00', '2026-12-20 12:09:00'),
  (9121, 9002, 'Arduino Uno Starter Kit', 'Engineering & Lab Gear', 'Field Tested', 32.00,
   'Microcontroller starter kit with USB cable, jumper wires, and components.', 'Engineering & Technology Hall',
   'active', 9004, '2026-12-20 13:10:00', '2026-12-20 12:10:00'),
  (9122, 9003, 'Raspberry Pi Development Board', 'Engineering & Lab Gear', 'Refurbished Core', 68.00,
   'Single-board computer tested and ready for student programming projects.', 'Main University Library',
   'active', 9004, '2026-12-20 13:11:00', '2026-12-20 12:11:00'),
  (9123, 9002, 'Large Graph Paper Notebook Set', 'Calculators & Math', 'Factory Sealed / Calibrated', 12.00,
   'Set of three grid notebooks for mathematics and engineering classes.', 'North Quad Residential Center',
   'active', 9004, '2026-12-20 13:12:00', '2026-12-20 12:12:00'),
  (9124, 9003, 'USB-C Multiport Dock', 'Laptops & Computers', 'Field Tested', 49.00,
   'Multiport dock with HDMI, USB, and power pass-through, fully tested.', 'Main University Library',
   'active', 9004, '2026-12-20 13:13:00', '2026-12-20 12:13:00'),
  (9125, 9002, 'Mirrorless Digital Camera', 'Engineering & Lab Gear', 'Field Tested', 280.00,
   'Entry-level camera body with a working screen and rechargeable battery.', 'Student Union Lobby',
   'active', 9004, '2026-12-20 13:14:00', '2026-12-20 12:14:00'),
  (9126, 9003, 'Portable 1 TB Solid State Drive', 'Laptops & Computers', 'Factory Sealed / Calibrated', 64.00,
   'Compact external solid-state drive for project files and backups.', 'Campus Dining Hub',
   'active', 9004, '2026-12-20 13:15:00', '2026-12-20 12:15:00'),
  (9127, 9002, 'Introductory Physics Textbook', 'Engineering & Lab Gear', 'Field Tested', 30.00,
   'Used physics textbook with all chapters intact and light highlighting.', 'Engineering & Technology Hall',
   'active', 9004, '2026-12-20 13:16:00', '2026-12-20 12:16:00'),
  (9128, 9003, 'Commuter Bike Helmet', 'Campus Transit', 'Factory Sealed / Calibrated', 28.00,
   'New adjustable helmet with reflective details for campus commuting.', 'North Quad Residential Center',
   'active', 9004, '2026-12-20 13:17:00', '2026-12-20 12:17:00'),
  (9129, 9002, 'City Commuter Bicycle', 'Campus Transit', 'Field Tested', 160.00,
   'Comfortable campus bicycle with working lights and recently tuned brakes.', 'Student Union Lobby',
   'active', 9004, '2026-12-20 13:18:00', '2026-12-20 12:18:00'),
  (9130, 9003, 'Robotics Learning Kit', 'Engineering & Lab Gear', 'Refurbished Core', 75.00,
   'Programmable robotics kit with controller, motors, and assembly guide.', 'Main University Library',
   'active', 9004, '2026-12-20 13:19:00', '2026-12-20 12:19:00');

INSERT IGNORE INTO listing_photos (listing_id, file_path, position)
VALUES
  (9101, 'uploads/demo-listing.svg', 1),
  (9102, 'uploads/demo-listing.svg', 1),
  (9103, 'uploads/demo-listing.svg', 1),
  (9111, 'uploads/demo-listing-11.svg', 1),
  (9112, 'uploads/demo-listing-12.svg', 1),
  (9113, 'uploads/demo-listing-13.svg', 1),
  (9114, 'uploads/demo-listing-14.svg', 1),
  (9115, 'uploads/demo-listing-15.svg', 1),
  (9116, 'uploads/demo-listing-16.svg', 1),
  (9117, 'uploads/demo-listing-17.svg', 1),
  (9118, 'uploads/demo-listing-18.svg', 1),
  (9119, 'uploads/demo-listing-19.svg', 1),
  (9120, 'uploads/demo-listing-20.svg', 1),
  (9121, 'uploads/demo-listing-21.svg', 1),
  (9122, 'uploads/demo-listing-22.svg', 1),
  (9123, 'uploads/demo-listing-23.svg', 1),
  (9124, 'uploads/demo-listing-24.svg', 1),
  (9125, 'uploads/demo-listing-25.svg', 1),
  (9126, 'uploads/demo-listing-26.svg', 1),
  (9127, 'uploads/demo-listing-27.svg', 1),
  (9128, 'uploads/demo-listing-28.svg', 1),
  (9129, 'uploads/demo-listing-29.svg', 1),
  (9130, 'uploads/demo-listing-30.svg', 1);

INSERT IGNORE INTO orders
  (id, order_code, buyer_id, pickup_location, payment_method, notes, subtotal, reserve_fee, total, status, created_at)
VALUES
  (9201, 'ORD-DEMO-0001', 9001, 'Main University Library', 'Campus Escrow Protection',
   'Please message me to arrange a pickup time.', 85.00, 2.13, 87.13, 'reserved', '2026-12-20 12:00:00');

INSERT IGNORE INTO order_items (id, order_id, listing_id, seller_id, unit_price, quantity)
VALUES (9201, 9201, 9102, 9003, 85.00, 1);

INSERT IGNORE INTO conversations (id, listing_id, buyer_id, seller_id, created_at)
VALUES (9301, 9101, 9001, 9002, '2026-12-20 10:45:00');

INSERT IGNORE INTO messages (id, conversation_id, sender_id, body, created_at)
VALUES
  (9401, 9301, 9001, 'Hi, is the laptop still available? Could I meet near the engineering hall?', '2026-12-20 10:46:00'),
  (9402, 9301, 9002, 'Yes, it is available. I can meet at the engineering hall lobby after class.', '2026-12-20 10:52:00');

INSERT IGNORE INTO listing_reports
  (id, listing_id, reporter_id, reason, details, status, moderator_id, resolution_note, created_at, resolved_at)
VALUES
  (9501, 9101, 9001, 'Misleading description',
   'Please confirm the listed storage size before purchase.', 'pending', NULL, '', '2026-12-20 11:30:00', NULL),
  (9502, 9101, 9006, 'Other safety concern',
   'I could not confirm the pickup location.', 'dismissed', 9004,
   'Reviewed the listing and confirmed the campus pickup location with the seller.',
   '2026-12-20 11:35:00', '2026-12-20 12:15:00');

INSERT IGNORE INTO user_actions (id, user_id, admin_id, action, reason, created_at)
VALUES
  (9601, 9006, 9005, 'suspended', 'Demo record for testing account moderation.', '2026-12-20 12:30:00');

INSERT IGNORE INTO platform_settings (setting_key, setting_value, updated_by)
VALUES
  ('commission_percent', '2.5', 9005),
  ('maintenance_mode', 'false', 9005);

UPDATE platform_settings
SET updated_by = 9005
WHERE setting_key IN ('commission_percent', 'maintenance_mode');

COMMIT;
