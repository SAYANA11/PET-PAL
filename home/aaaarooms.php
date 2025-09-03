<?php
// Fetch availability for each room
$room1_available = getRoomAvailability(1);
$room2_available = getRoomAvailability(2);
$room3_available = getRoomAvailability(3);
$room4_available = getRoomAvailability(4);
$room5_available = getRoomAvailability(5);
$room6_available = getRoomAvailability(6);
function getRoomAvailability($room_id)
{
    global $con;
    // Query the database for the available_rooms for each room
    $stmt = $con->prepare("SELECT available_rooms FROM rooms WHERE room_id = ?");
    $stmt->bind_param("i", $room_id);
    $stmt->execute();
    $stmt->bind_result($available_rooms);
    $stmt->fetch();
    $stmt->close();
    return $available_rooms > 0 ? true : false;
}
?>
 <div class="room-options"></div>
<div class="room-card" id="room1-card">
    <input type="checkbox" id="room1" class="room-toggle" value="1" style="display: none;" <?php if (!$room1_available)
        echo 'disabled'; ?> />
    <label for="room1" class="room-label">
        <img src="imgb/standard-kennels.jpg" alt="Standard Room">
        <p class="room-price">₱320/day</p>
    </label>
    <div class="room-info">
        <p>A perfect space for small to medium dogs with basic amenities.</p>
    </div>
    <button class="select-button" data-price="320" data-room-id="1" <?php if (!$room1_available)
        echo 'disabled'; ?>>
        <?= $room1_available ? 'Select' : 'Not Available' ?>
    </button>
</div>

<div class="room-card" id="room2-card">
    <input type="checkbox" id="room2" class="room-toggle" value="2" style="display: none;" <?php if (!$room2_available)
        echo 'disabled'; ?> />
    <label for="room2" class="room-label">
        <img src="imgb/spacious-kennels.jpg" alt="Spacious Room">
        <p class="room-price">₱450/day</p>
    </label>
    <div class="room-info">
        <p>Designed for dogs, providing ample space to move around, rest, and play.</p>
    </div>
    <button class="select-button" data-price="450" data-room-id="2" <?php if (!$room2_available)
        echo 'disabled'; ?>>
        <?= $room2_available ? 'Select' : 'Not Available' ?>
    </button>
</div>

<div class="room-card" id="room3-card">
    <input type="checkbox" id="room3" class="room-toggle" value="3" style="display: none;" <?php if (!$room3_available)
        echo 'disabled'; ?> />
    <label for="room3" class="room-label">
        <img src="imgb/dogplayroom.jpg" alt="Playroom">
        <p class="room-price">₱60/day</p>
    </label>
    <div class="room-info">
        <p>An area for dogs to interact and socialize during playtime.</p>
    </div>
    <button class="select-button" data-price="60" data-room-id="3" <?php if (!$room3_available)
        echo 'disabled'; ?>>
        <?= $room3_available ? 'Select' : 'Not Available' ?>
    </button>
</div>

<div class="room-card" id="room4-card">
    <input type="checkbox" id="room4" class="room-toggle" value="4" style="display: none;" <?php if (!$room4_available)
        echo 'disabled'; ?> />
    <label for="room4" class="room-label">
        <img src="imgb/cat-cages.jpg" alt="Cat Cages">
        <p class="room-price">₱250/day</p>
    </label>
    <div class="room-info">
        <p>Individual cages with space for a litter box, food, water, and rest.</p>
    </div>
    <button class="select-button" data-price="250" data-room-id="4" <?php if (!$room4_available)
        echo 'disabled'; ?>>
        <?= $room4_available ? 'Select' : 'Not Available' ?>
    </button>
</div>

<div class="room-card" id="room5-card">
    <input type="checkbox" id="room5" class="room-toggle" value="5" style="display: none;" <?php if (!$room5_available)
        echo 'disabled'; ?> />
    <label for="room5" class="room-label">
        <img src="imgb/catio.jpg" alt="Cats Catio">
        <p class="room-price">₱150/day</p>
    </label>
    <div class="room-info">
        <p>A space that allows cats to safely play, climb, and relax.</p>
    </div>
    <button class="select-button" data-price="150" data-room-id="5" <?php if (!$room5_available)
        echo 'disabled'; ?>>
        <?= $room5_available ? 'Select' : 'Not Available' ?>
    </button>
</div>

<div class="room-card" id="room6-card">
    <input type="checkbox" id="room6" class="room-toggle" value="6" style="display: none;" <?php if (!$room6_available)
        echo 'disabled'; ?> />
    <label for="room6" class="room-label">
        <img src="imgb/catplayroom.jpg" alt="Cat Playroom">
        <p class="room-price">₱60/day</p>
    </label>
    <div class="room-info">
        <p>Designated space where cats can socialize, play, and exercise.</p>
    </div>
    <button class="select-button" data-price="60" data-room-id="6" <?php if (!$room6_available)
        echo 'disabled'; ?>>
        <?= $room6_available ? 'Select' : 'Not Available' ?>
    </button>
</div>