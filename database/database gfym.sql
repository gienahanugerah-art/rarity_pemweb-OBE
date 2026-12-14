SELECT id, nama, email, role
FROM users
WHERE email IN (
    'admin@mua.local',
    'petugas@mua.local',
    'viewer@mua.local'
);