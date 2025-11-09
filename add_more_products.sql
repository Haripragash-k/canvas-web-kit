-- Add 50+ Medical Products (Tablets, Syrups, Injections, Equipment)
USE shopdb;

INSERT INTO products (name, price, short_desc, description, category_id, image_url, created_at) VALUES
-- More Medicines (Tablets, Capsules, Syrups)
('Ibuprofen 400mg', 65.00, 'Anti-inflammatory painkiller', 'Ibuprofen tablets for pain and inflammation. Pack of 10 tablets. Take after meals.', 1, 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=800', NOW()),
('Cetirizine 10mg', 55.00, 'Anti-allergy tablets', 'Antihistamine for allergic reactions. Pack of 10 tablets. Non-drowsy formula.', 1, 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=800', NOW()),
('Omeprazole 20mg', 95.00, 'Acid reflux treatment', 'Proton pump inhibitor for acid reflux and heartburn. 14 capsules pack.', 1, 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=800', NOW()),
('Metformin 500mg', 120.00, 'Diabetes management', 'Blood sugar control tablets. Pack of 30 tablets. For Type 2 diabetes.', 1, 'https://images.unsplash.com/photo-1550572017-edd951aa8f72?w=800', NOW()),
('Atorvastatin 10mg', 180.00, 'Cholesterol reducer', 'Statin medication for lowering cholesterol. 30 tablets pack.', 1, 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=800', NOW()),
('Azithromycin 500mg', 150.00, 'Antibiotic tablets', 'Macrolide antibiotic for infections. Pack of 6 tablets. Prescription required.', 1, 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=800', NOW()),
('Aspirin 75mg', 45.00, 'Blood thinner', 'Low-dose aspirin for heart health. Pack of 30 tablets. Doctor prescribed.', 1, 'https://images.unsplash.com/photo-1550572017-edd951aa8f72?w=800', NOW()),
('Diclofenac 50mg', 70.00, 'Pain & inflammation relief', 'NSAID for pain and swelling. Pack of 10 tablets. Take with food.', 1, 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=800', NOW()),
('Montelukast 10mg', 135.00, 'Asthma prevention', 'Leukotriene inhibitor for asthma. Pack of 30 tablets. Once daily.', 1, 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=800', NOW()),
('Ranitidine 150mg', 80.00, 'Acid reducer', 'H2 blocker for stomach acid. Pack of 10 tablets. Relief from acidity.', 1, 'https://images.unsplash.com/photo-1550572017-edd951aa8f72?w=800', NOW()),
('Domperidone 10mg', 65.00, 'Anti-nausea tablets', 'Treats nausea and vomiting. Pack of 10 tablets. Before meals.', 1, 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=800', NOW()),
('Prednisolone 5mg', 110.00, 'Steroid anti-inflammatory', 'Corticosteroid tablets. Pack of 10. Prescription required.', 1, 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=800', NOW()),
('Levothyroxine 100mcg', 95.00, 'Thyroid hormone', 'Thyroid replacement therapy. Pack of 30 tablets. Morning dose.', 1, 'https://images.unsplash.com/photo-1550572017-edd951aa8f72?w=800', NOW()),
('Losartan 50mg', 145.00, 'Blood pressure medication', 'ARB for hypertension. Pack of 30 tablets. Once daily.', 1, 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=800', NOW()),
('Pantoprazole 40mg', 105.00, 'Gastric protection', 'PPI for stomach ulcers and GERD. Pack of 14 tablets.', 1, 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?w=800', NOW()),

-- Syrups & Liquid Medicines
('Multivitamin Syrup', 125.00, 'Children vitamin syrup', 'Complete multivitamin for kids. 200ml bottle. Delicious orange flavor.', 1, 'https://images.unsplash.com/photo-1471864190281-a93a3070b6de?w=800', NOW()),
('Antacid Suspension', 85.00, 'Quick acid relief', 'Liquid antacid for instant heartburn relief. 200ml bottle. Mint flavor.', 1, 'https://images.unsplash.com/photo-1471864190281-a93a3070b6de?w=800', NOW()),
('Iron Supplement Syrup', 115.00, 'Iron deficiency treatment', 'Liquid iron supplement. 200ml. For anemia treatment.', 1, 'https://images.unsplash.com/photo-1471864190281-a93a3070b6de?w=800', NOW()),
('Cold & Flu Syrup', 110.00, 'Multi-symptom relief', 'Relieves cold, cough, fever. 100ml bottle. For adults.', 1, 'https://images.unsplash.com/photo-1471864190281-a93a3070b6de?w=800', NOW()),
('Calcium Syrup', 130.00, 'Bone health liquid', 'Calcium supplement for kids and adults. 200ml. Strawberry flavor.', 1, 'https://images.unsplash.com/photo-1471864190281-a93a3070b6de?w=800', NOW()),

-- Medical Equipment
('Infrared Thermometer', 899.00, 'Non-contact temperature', 'Forehead infrared thermometer. Instant reading. Battery included.', 2, 'https://images.unsplash.com/photo-1584362917165-526a968579e8?w=800', NOW()),
('Stethoscope', 1299.00, 'Professional dual head', 'Medical stethoscope for doctors. Dual head design. Premium quality.', 2, 'https://images.unsplash.com/photo-1631815589968-fdb09a223b1e?w=800', NOW()),
('Wheelchair', 8999.00, 'Foldable mobility aid', 'Lightweight foldable wheelchair. Weight capacity 120kg. With footrests.', 2, 'https://images.unsplash.com/photo-1582719366055-e5c0f297c3c7?w=800', NOW()),
('Walking Stick', 399.00, 'Adjustable height', 'Aluminum walking cane. Height adjustable. Non-slip rubber tip.', 2, 'https://images.unsplash.com/photo-1582719366055-e5c0f297c3c7?w=800', NOW()),
('Oxygen Concentrator', 35999.00, 'Home oxygen therapy', 'Portable oxygen concentrator. 5L capacity. Digital display.', 2, 'https://images.unsplash.com/photo-1631815589968-fdb09a223b1e?w=800', NOW()),
('ECG Machine', 12999.00, 'Portable heart monitor', '12-lead ECG device. Digital display. With printer.', 2, 'https://images.unsplash.com/photo-1615486511484-92e172cc4fe0?w=800', NOW()),
('CPAP Machine', 28999.00, 'Sleep apnea treatment', 'Auto CPAP with heated humidifier. Quiet operation. Mask included.', 2, 'https://images.unsplash.com/photo-1631815589968-fdb09a223b1e?w=800', NOW()),
('Vaporizer Steam Inhaler', 699.00, 'Nasal congestion relief', 'Electric steam vaporizer. 1.5L capacity. Auto shut-off.', 2, 'https://images.unsplash.com/photo-1584017911766-d451b3d0e843?w=800', NOW()),
('Heating Pad', 599.00, 'Electric heat therapy', 'Electric heating pad for pain relief. 3 heat settings. Auto timer.', 2, 'https://images.unsplash.com/photo-1585829365295-ab7cd400c167?w=800', NOW()),
('Compression Stockings', 499.00, 'Varicose vein support', 'Medical compression socks. Improves circulation. Size L.', 2, 'https://images.unsplash.com/photo-1603398938378-e54eab446dde?w=800', NOW()),

-- Health Supplements
('Vitamin D3 5000IU', 349.00, 'Bone & immunity support', 'High potency Vitamin D. 60 softgels. Supports calcium absorption.', 3, 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=800', NOW()),
('B-Complex Tablets', 299.00, 'Energy & metabolism', 'Complete B vitamins. 30 tablets. Boosts energy levels.', 3, 'https://images.unsplash.com/photo-1543363136-aa6e8c0c0456?w=800', NOW()),
('Zinc Tablets 50mg', 249.00, 'Immune system booster', 'Zinc supplement for immunity. 60 tablets. Supports wound healing.', 3, 'https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?w=800', NOW()),
('Magnesium Citrate', 399.00, 'Muscle & nerve support', 'Magnesium supplement. 60 capsules. Helps muscle relaxation.', 3, 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=800', NOW()),
('Probiotics 10 Billion CFU', 899.00, 'Digestive health', 'Multi-strain probiotic. 30 capsules. Supports gut health.', 3, 'https://images.unsplash.com/photo-1543363136-aa6e8c0c0456?w=800', NOW()),
('CoQ10 100mg', 799.00, 'Heart health antioxidant', 'Coenzyme Q10 supplement. 60 softgels. Energy production.', 3, 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=800', NOW()),
('Collagen Powder', 1499.00, 'Skin & joint health', 'Hydrolyzed collagen peptides. 300g. Unflavored powder.', 3, 'https://images.unsplash.com/photo-1579722820308-d74e571900a9?w=800', NOW()),
('Iron + Vitamin C', 299.00, 'Anemia prevention', 'Iron supplement with C. 60 tablets. Gentle on stomach.', 3, 'https://images.unsplash.com/photo-1526256262350-7da7584cf5eb?w=800', NOW()),
('Turmeric Curcumin', 549.00, 'Anti-inflammatory herb', 'Turmeric with black pepper. 60 capsules. Natural inflammation support.', 3, 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=800', NOW()),
('Ashwagandha Extract', 649.00, 'Stress relief ayurvedic', 'Ashwagandha root extract. 60 capsules. Reduces stress and anxiety.', 3, 'https://images.unsplash.com/photo-1543363136-aa6e8c0c0456?w=800', NOW()),

-- Personal Care
('Digital Ear Thermometer', 449.00, 'Quick ear temperature', 'Infrared ear thermometer. 1-second reading. Memory function.', 4, 'https://images.unsplash.com/photo-1584362917165-526a968579e8?w=800', NOW()),
('Alcohol Swabs (100pcs)', 149.00, 'Antiseptic wipes', 'Sterile alcohol prep pads. Box of 100. 70% isopropyl alcohol.', 4, 'https://images.unsplash.com/photo-1584744982491-665216d95f8b?w=800', NOW()),
('Antiseptic Liquid 500ml', 199.00, 'Wound disinfectant', 'Antiseptic solution for cuts. 500ml bottle. Kills 99.9% germs.', 4, 'https://images.unsplash.com/photo-1584744982491-665216d95f8b?w=800', NOW()),
('Gauze Pads Sterile (50pcs)', 199.00, 'Wound dressing pads', 'Sterile gauze pads 4x4 inch. Pack of 50. For wound care.', 4, 'https://images.unsplash.com/photo-1603398938378-e54eab446dde?w=800', NOW()),
('Medical Tape', 89.00, 'Surgical adhesive tape', 'Hypoallergenic medical tape. 2.5cm x 5m. Gentle on skin.', 4, 'https://images.unsplash.com/photo-1603398938378-e54eab446dde?w=800', NOW()),
('Elastic Bandage', 125.00, 'Compression wrap', 'Elastic compression bandage. 4 inch x 5 yards. Reusable with clips.', 4, 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=800', NOW()),
('Disposable Syringes 5ml (10pcs)', 120.00, 'Sterile syringes', 'Disposable syringes with needles. Pack of 10. Medical grade.', 4, 'https://images.unsplash.com/photo-1603398938378-e54eab446dde?w=800', NOW()),
('Pill Organizer 7-Day', 149.00, 'Weekly medication box', '7-day pill organizer. 4 compartments per day. BPA-free plastic.', 4, 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?w=800', NOW()),
('Nebulizer Mask Adult', 149.00, 'Replacement nebulizer mask', 'Adult nebulizer face mask. Universal fit. Soft PVC material.', 4, 'https://images.unsplash.com/photo-1584017911766-d451b3d0e843?w=800', NOW()),
('Medical Scissors', 199.00, 'Stainless steel bandage scissors', 'Professional medical scissors. 14cm. Sharp and durable.', 4, 'https://images.unsplash.com/photo-1603398938378-e54eab446dde?w=800', NOW());
