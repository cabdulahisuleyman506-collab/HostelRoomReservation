-- Fictional rooms for local development. Existing room names are left unchanged.
INSERT INTO rooms (name, room_type, description, capacity, price_per_night) VALUES
  ('Room 101', 'Twin', 'A bright room with two single beds.', 2, 850.00),
  ('Room 102', 'Twin', 'A quiet room with two single beds.', 2, 900.00),
  ('Room 201', 'Double', 'A private room with one double bed.', 2, 1100.00),
  ('Room 202', 'Four-bed', 'A shared room for a group of up to four.', 4, 1450.00)
ON DUPLICATE KEY UPDATE id = rooms.id;
