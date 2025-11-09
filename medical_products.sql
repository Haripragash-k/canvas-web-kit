-- Medical Products Data
USE shopdb;

INSERT INTO products (name, price, short_desc, description, category_id, image_url, created_at) VALUES
-- Medicines
('Paracetamol 500mg', 45.00, 'Pain relief & fever reducer', 'Effective paracetamol tablets for pain and fever relief. Pack of 10 tablets. Consult doctor before use.', 1, 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=800', NOW()),
('Amoxicillin 250mg', 120.00, 'Antibiotic capsules', 'Broad-spectrum antibiotic for bacterial infections. Pack of 10 capsules. Prescription required.', 1, 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=800', NOW()),
('Vitamin C Tablets', 85.00, 'Immunity booster - 500mg', 'Vitamin C supplement for immunity. Pack of 30 tablets. Helps boost immune system.', 1, 'https://images.unsplash.com/photo-1550572017-edd951aa8f72?w=800', NOW()),
('Cough Syrup', 95.00, 'Relief from dry cough', 'Effective cough suppressant syrup. 100ml bottle. Provides quick relief from dry cough.', 1, 'https://images.unsplash.com/photo-1471864190281-a93a3070b6de?w=800', NOW()),

-- Medical Equipment
('Digital Thermometer', 250.00, 'Fast & accurate temperature', 'Digital thermometer with LCD display. Quick 60-second reading. Battery included.', 2, 'https://images.unsplash.com/photo-1584362917165-526a968579e8?w=800', NOW()),
('Blood Pressure Monitor', 1899.00, 'Automatic BP machine', 'Digital blood pressure monitor with large display. Memory for 60 readings. Includes cuff.', 2, 'https://images.unsplash.com/photo-1615486511484-92e172cc4fe0?w=800', NOW()),
('Pulse Oximeter', 999.00, 'SpO2 & heart rate monitor', 'Fingertip pulse oximeter. Measures blood oxygen and pulse rate. LED display.', 2, 'https://images.unsplash.com/photo-1584017911766-d451b3d0e843?w=800', NOW()),
('Nebulizer Machine', 2499.00, 'For respiratory relief', 'Portable nebulizer for asthma and breathing problems. Includes mask and accessories.', 2, 'https://images.unsplash.com/photo-1631815589968-fdb09a223b1e?w=800', NOW()),
('Glucometer Kit', 850.00, 'Blood glucose monitor', 'Digital glucometer with 25 test strips. Quick and accurate blood sugar testing.', 2, 'https://images.unsplash.com/photo-1615461066841-6116e61058f4?w=800', NOW()),

-- Health Supplements
('Omega-3 Fish Oil', 599.00, 'Heart & brain health', 'Premium Omega-3 capsules. 60 softgels. Supports heart and brain function.', 3, 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=800', NOW()),
('Multivitamin Tablets', 449.00, 'Complete daily nutrition', 'Daily multivitamin with 25+ essential nutrients. 30 tablets. Boosts energy and immunity.', 3, 'https://images.unsplash.com/photo-1543363136-aa6e8c0c0456?w=800', NOW()),
('Protein Powder 1kg', 1299.00, 'Whey protein isolate', 'High-quality whey protein for muscle building. 1kg pack. Chocolate flavor.', 3, 'https://images.unsplash.com/photo-1579722820308-d74e571900a9?w=800', NOW()),
('Calcium + Vitamin D', 299.00, 'Bone health supplement', 'Calcium with Vitamin D3 tablets. 60 tablets. Strengthens bones and teeth.', 3, 'https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?w=800', NOW()),

-- Personal Care
('N95 Face Masks (Pack of 10)', 399.00, 'Premium protection masks', '5-layer N95 masks. Pack of 10. Offers 95% filtration efficiency.', 4, 'https://images.unsplash.com/photo-1584634731339-252c581abfc5?w=800', NOW()),
('Hand Sanitizer 500ml', 199.00, 'Alcohol-based gel', '70% alcohol-based hand sanitizer. 500ml pump bottle. Kills 99.9% germs.', 4, 'https://images.unsplash.com/photo-1584744982491-665216d95f8b?w=800', NOW()),
('Surgical Gloves (100 pcs)', 450.00, 'Latex-free disposable', 'Disposable examination gloves. Box of 100. Powder-free and latex-free.', 4, 'https://images.unsplash.com/photo-1603398938378-e54eab446dde?w=800', NOW()),
('First Aid Kit', 899.00, 'Complete emergency kit', 'Comprehensive first aid kit with bandages, antiseptic, scissors, and more. 50+ items.', 4, 'https://images.unsplash.com/photo-1603398938378-e54eab446dde?w=800', NOW()),
('Digital Weight Scale', 1299.00, 'Body weight monitor', 'Digital bathroom scale with LCD display. Measures up to 180kg. Tempered glass platform.', 4, 'https://images.unsplash.com/photo-1576671081837-49000212a370?w=800', NOW()),
('Hot Water Bag', 199.00, 'Pain relief therapy', 'Rubber hot water bag for pain relief. 2-liter capacity. Comes with soft cover.', 4, 'https://images.unsplash.com/photo-1585829365295-ab7cd400c167?w=800', NOW()),
('Cotton Bandage Roll', 75.00, 'Medical grade bandage', 'Sterile cotton bandage roll. 6cm x 4m. For wound dressing and support.', 4, 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=800', NOW());
