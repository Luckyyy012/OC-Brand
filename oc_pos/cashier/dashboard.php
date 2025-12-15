<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require "../db.php";

/* Must be logged in */
if (empty($_SESSION['user_id'])) {
    header("Location: ../home.php");
    exit;
}

/* Verify user & role */
$stmt = $conn->prepare("SELECT role FROM accounts WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

/* Invalid session */
if (!$user) {
    session_destroy();
    header("Location: ../home.php");
    exit;
}

/* Admin-only */
if ($user['role'] !== 'cashier') {
    header("Location: pos.php");
    exit;
}

$_SESSION['role'] = $user['role'];

/* Page info */
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$pageTitle   = ucfirst(str_replace('_', ' ', $currentPage));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard - OC Brand</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<?php if (isset($_SESSION['toast'])): ?>
    <div class="toast <?= $_SESSION['toast']['type'] ?>">
        <?= htmlspecialchars($_SESSION['toast']['msg']) ?>
    </div>
<?php unset($_SESSION['toast']); endif; ?>


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            display: flex;
            background-color: #f4f4f4;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            padding: 50px;
            margin-left: 250px;
            overflow-y: auto;
        }

        .dashboard-header {
            margin-bottom: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dashboard-header h1 {
            font-size: 34px;
            font-weight: 700;
            color: #1a1a1a;
        }

        /* Real-time date/time */
        .datetime-box {
            text-align: right;
        }

        .datetime-box .time {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a1a;
        }

        .datetime-box .date {
            font-size: 16px;
            color: #555;
        }

        /* Cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            transition: .3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 28px rgba(0,0,0,0.14);
        }

        .card h3 {
            font-size: 18px;
            color: #555;
        }

        .value {
            font-size: 32px;
            font-weight: 700;
            margin-top: 10px;
            color: #1a1a1a;
        }

        .card i {
            font-size: 42px;
            color: #d4af37;
            float: right;
            margin-top: -40px;
        }

        h2.section-title {
            font-size: 24px;
            font-weight: 600;
            margin: 35px 0 15px 0;
            color: #1a1a1a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
        }

        th, td {
            padding: 16px;
            font-size: 16px;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #1a1a1a;
            color: #d4af37;
            text-align: left;
        }

        tr:hover {
            background: #f5f5f5;
        }
        .toast{
            position:fixed;
            top:30px;
            right:30px;
            padding:14px 22px;
            border-radius:14px;
            font-size:14px;
            font-weight:600;
            color:#fff;
            box-shadow:0 10px 25px rgba(0,0,0,.25);
            animation:slideIn .4s ease, fadeOut .4s ease 2.6s forwards;
            z-index:9999;
        }

        .toast.success{
            background:linear-gradient(135deg,#22c55e,#16a34a);
        }

        .toast.error{
            background:linear-gradient(135deg,#ef4444,#b91c1c);
        }

        @keyframes slideIn{
            from{transform:translateX(120%);opacity:0}
            to{transform:translateX(0);opacity:1}
        }

        @keyframes fadeOut{
            to{opacity:0;transform:translateX(120%)}
        }
    </style>
</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">

    <!-- Header with Real-Time Clock -->
    <div class="dashboard-header">
        <h1>Dashboard</h1>

        <div class="datetime-box">
            <div class="time" id="realTime">--:--:--</div>
            <div class="date" id="realDate">Loading date...</div>
        </div>
    </div>


    <!-- Dashboard Cards -->
    <div class="cards">
        <div class="card">
            <h3>Today's Sales</h3>
            <div class="value">₱45,200</div>
            <i class="fas fa-chart-line"></i>
        </div>

        <div class="card">
            <h3>Total Transactions</h3>
            <div class="value">42</div>
            <i class="fas fa-receipt"></i>
        </div>

        <div class="card">
            <h3>Items Sold Today</h3>
            <div class="value">318</div>
            <i class="fas fa-shopping-basket"></i>
        </div>

        <div class="card">
            <h3>Low Stock Items</h3>
            <div class="value">12</div>
            <i class="fas fa-box-open"></i>
        </div>
    </div>

    <!-- Recent Transactions -->
    <h2 class="section-title">Recent Transactions</h2>
    <table>
        <tr>
            <th>Receipt No.</th>
            <th>Total Amount</th>
            <th>Time</th>
        </tr>
        <tr>
            <td>RCPT-1023</td>
            <td>₱350</td>
            <td>10:32 AM</td>
        </tr>
        <tr>
            <td>RCPT-1022</td>
            <td>₱150</td>
            <td>10:20 AM</td>
        </tr>
        <tr>
            <td>RCPT-1021</td>
            <td>₱290</td>
            <td>9:55 AM</td>
        </tr>
    </table>

    <!-- Low Stock -->
    <h2 class="section-title">Low Stock Items</h2>
    <table>
        <tr>
            <th>Item</th>
            <th>Stock Left</th>
            <th>Category</th>
        </tr>
        <tr>
            <td>Chocolate Bar</td>
            <td>3</td>
            <td>Snacks</td>
        </tr>
        <tr>
            <td>Chips</td>
            <td>2</td>
            <td>Snacks</td>
        </tr>
        <tr>
            <td>Soft Drink</td>
            <td>5</td>
            <td>Beverages</td>
        </tr>
    </table>

</div>


<!-- REAL-TIME CLOCK SCRIPT -->
<script>
function updateClock() {
    const now = new Date();

    // Time
    let hours = now.getHours();
    let minutes = now.getMinutes();
    let seconds = now.getSeconds();
    const ampm = hours >= 12 ? "PM" : "AM";

    hours = hours % 12 || 12; // convert to 12-hour format

    document.getElementById("realTime").textContent =
        `${hours.toString().padStart(2, '0')}:` +
        `${minutes.toString().padStart(2, '0')}:` +
        `${seconds.toString().padStart(2, '0')} ${ampm}`;

    // Date
    const dateOptions = { weekday: "long", year: "numeric", month: "long", day: "numeric" };
    document.getElementById("realDate").textContent =
        now.toLocaleDateString("en-US", dateOptions);
}

setInterval(updateClock, 1000);
updateClock();
</script>

</body>
</html>
