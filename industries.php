<?php
$pageTitle = 'Industries We Serve';
include 'includes/header.php';
?>

<div
    style="background: url('assets/images/wood-texture.jpg') center/cover; padding: 60px 0; color: white; margin-bottom: 40px; position: relative;">
    <div style="background: rgba(0,0,0,0.6); position: absolute; top:0; left:0; width:100%; height:100%;"></div>
    <div class="container" style="position: relative; z-index: 1;">
        <h1>Industries We Serve</h1>
        <p>Tailored furniture solutions for every sector.</p>
    </div>
</div>

<div class="container" style="margin-bottom: 80px;">

    <div style="display: grid; grid-template-columns: 1fr; gap: 40px;">

        <!-- Corporate -->
        <div
            style="display: flex; gap: 30px; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 30px;">
            <div style="flex: 1;">
                <h2 style="color: var(--primary-color);">Corporate Offices</h2>
                <p style="margin-bottom: 15px;">
                    We design and manufacture ergonomic office furniture including workstations, executive desks,
                    conference tables, and storage units. Our designs prioritize comfort and productivity.
                </p>
                <ul class="fa-ul" style="margin-left: 20px;">
                    <li><span class="fa-li"><i class="fas fa-check-circle"
                                style="color: var(--secondary-color);"></i></span>Custom Reception Desks</li>
                    <li><span class="fa-li"><i class="fas fa-check-circle"
                                style="color: var(--secondary-color);"></i></span>Boardroom Solutions</li>
                    <li><span class="fa-li"><i class="fas fa-check-circle"
                                style="color: var(--secondary-color);"></i></span>Filing & Storage Cabinets</li>
                </ul>
            </div>
            <div
                style="flex: 1; height: 250px; background: #ddd; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-building" style="font-size: 4rem; color: #aaa;"></i>
            </div>
        </div>

        <!-- Hotels -->
        <div
            style="display: flex; flex-direction: row-reverse; gap: 30px; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 30px;">
            <div style="flex: 1;">
                <h2 style="color: var(--primary-color);">Hotels & Hospitality</h2>
                <p style="margin-bottom: 15px;">
                    Create a luxurious guest experience with our durable and stylish hotel furniture. We supply bedroom
                    sets, lobby furniture, and restaurant seating.
                </p>
                <ul class="fa-ul" style="margin-left: 20px;">
                    <li><span class="fa-li"><i class="fas fa-check-circle"
                                style="color: var(--secondary-color);"></i></span>Guest Room Wardrobes & Beds</li>
                    <li><span class="fa-li"><i class="fas fa-check-circle"
                                style="color: var(--secondary-color);"></i></span>Lounge & Lobby Seating</li>
                    <li><span class="fa-li"><i class="fas fa-check-circle"
                                style="color: var(--secondary-color);"></i></span>Dining Area Furniture</li>
                </ul>
            </div>
            <div
                style="flex: 1; height: 250px; background: #ddd; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-hotel" style="font-size: 4rem; color: #aaa;"></i>
            </div>
        </div>

        <!-- Schools -->
        <div
            style="display: flex; gap: 30px; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 30px;">
            <div style="flex: 1;">
                <h2 style="color: var(--primary-color);">Schools & Institutions</h2>
                <p style="margin-bottom: 15px;">
                    Durable and safe furniture for educational environments. From student desks to laboratory benches,
                    we ensure meaningful learning spaces.
                </p>
                <ul class="fa-ul" style="margin-left: 20px;">
                    <li><span class="fa-li"><i class="fas fa-check-circle"
                                style="color: var(--secondary-color);"></i></span>Student Desks & Chairs</li>
                    <li><span class="fa-li"><i class="fas fa-check-circle"
                                style="color: var(--secondary-color);"></i></span>Library Shelving</li>
                    <li><span class="fa-li"><i class="fas fa-check-circle"
                                style="color: var(--secondary-color);"></i></span>Teacher's Podiums</li>
                </ul>
            </div>
            <div
                style="flex: 1; height: 250px; background: #ddd; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-university" style="font-size: 4rem; color: #aaa;"></i>
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>