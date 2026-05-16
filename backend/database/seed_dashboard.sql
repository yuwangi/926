-- Seed data for Dashboard Analytics verification

INSERT INTO asset_main (asset_no, asset_name, type_id, status_id, location_id, department_id, purchase_date, create_time, update_time) VALUES
('AST001', 'MacBook Pro M1', 1, 2, 1, 1, '2026-01-01', '2026-01-01 10:00:00', NOW()),
('AST002', 'Dell Monitor 27"', 2, 1, 1, 2, '2026-01-05', '2026-01-05 11:30:00', NOW()),
('AST003', 'Office Chair', 3, 1, 2, 3, '2026-01-10', '2026-01-10 09:15:00', NOW()),
('AST004', 'Meeting Table', 3, 2, 3, 1, '2026-01-12', '2026-01-12 14:20:00', NOW()),
('AST005', 'Projector Sony', 2, 4, 3, 4, '2026-01-15', '2026-01-15 16:45:00', NOW()),
('AST006', 'IPhone 15 Test Device', 1, 2, 1, 2, '2026-01-20', '2026-01-20 10:00:00', NOW()),
('AST007', 'Server Rack', 2, 1, 4, 3, '2026-01-22', '2026-01-22 11:00:00', NOW()),
('AST008', 'Printer HP', 2, 3, 2, 1, '2026-01-25', '2026-01-25 15:30:00', NOW()),
('AST009', 'MacBook Air M2', 1, 1, 1, 2, '2026-01-28', '2026-01-28 09:00:00', NOW()),
('AST010', 'Whiteboard', 3, 1, 3, 3, '2026-01-29', '2026-01-29 13:00:00', NOW()),
('AST011', 'Coffee Machine', 3, 1, 5, 4, '2026-01-30', '2026-01-30 08:30:00', NOW()),
('AST012', 'Backup Server', 2, 1, 4, 1, '2026-01-31', '2026-01-31 10:00:00', NOW());
