<?php
require_once __DIR__ . '/../src/bootstrap.php';

use App\Core\Database;
use App\Models\Room;
use App\Models\Guest;
use App\Models\Booking;

echo "Starting demo data initialization...\n";

$db = Database::getConnection();

// 1. Clear existing data (optional but recommended for a clean start)
$db->exec("SET FOREIGN_KEY_CHECKS = 0;");
$db->exec("TRUNCATE TABLE bookings;");
$db->exec("TRUNCATE TABLE guests;");
$db->exec("TRUNCATE TABLE rooms;");
$db->exec("SET FOREIGN_KEY_CHECKS = 1;");
echo "Existing data cleared.\n";

// 2. Seed Rooms
$roomTypes = ['Standard', 'Deluxe', 'Suite', 'Penthouse'];
$prices = [500000, 1000000, 2500000, 5000000];

for ($i = 1; $i <= 10; $i++) {
    $typeIndex = rand(0, 3);
    $status = (rand(0, 5) > 4) ? 'Occupied' : 'Available';
    $room = new Room(
        null,
        "10" . $i,
        $roomTypes[$typeIndex],
        $prices[$typeIndex],
        $status
    );
    
    $sql = "INSERT INTO rooms (name, type, price, status) VALUES (?, ?, ?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->execute([$room->name, $room->type, $room->price, $room->status]);
}
echo "10 rooms seeded.\n";

// 3. Seed Guests
$guests = [
    ['Nguyen Van A', '0987654321', 'A12345678'],
    ['Tran Thi B', '0912345678', 'B98765432'],
    ['Le Van C', '0933445566', 'C55667788'],
    ['Pham Minh D', '0944556677', 'D11223344']
];

foreach ($guests as $g) {
    $sql = "INSERT INTO guests (name, phone, id_card) VALUES (?, ?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->execute($g);
}
echo "Demo guests seeded.\n";

// 4. Seed some bookings
$dbGuests = $db->query("SELECT id FROM guests")->fetchAll(PDO::FETCH_COLUMN);
$dbRooms = $db->query("SELECT id, price FROM rooms")->fetchAll(PDO::FETCH_ASSOC);

foreach ($dbGuests as $index => $guestId) {
    $room = $dbRooms[$index % count($dbRooms)];
    $checkIn = date('Y-m-d', strtotime("-".rand(1, 5)." days"));
    $checkOut = date('Y-m-d', strtotime("+".rand(1, 5)." days"));
    
    $sql = "INSERT INTO bookings (guest_id, room_id, check_in, check_out, total_price, status) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        $guestId,
        $room['id'],
        $checkIn,
        $checkOut,
        $room['price'] * 2, // assume 2 days
        (strtotime($checkIn) <= time() && strtotime($checkOut) >= time()) ? 'CheckedIn' : 'Confirmed'
    ]);
}

echo "Demo bookings seeded.\n";
echo "Initialization complete!\n";
