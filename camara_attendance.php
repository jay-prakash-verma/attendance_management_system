<?php
session_start();
include("includes/db.php");

if (!isset($_SESSION['teacher'])) {
    header("Location: teacher_login.php");
    exit();
}

$teacher_id = $_SESSION['teacher'];
$today = date("Y-m-d");
$time = date("H:i:s");
$today_display = date("d M Y", strtotime($today));
$time_display = date("h:i A", strtotime($time));
$already_query = mysqli_query($conn, "SELECT status, time, photo FROM attendance WHERE teacher_id='$teacher_id' AND date='$today'");
$already_row = mysqli_fetch_assoc($already_query);

if (isset($_POST['submit'])) {
    if (empty($_POST['image'])) {
        die("Photo is required!");
    }

    $check = mysqli_query($conn, "SELECT teacher_id FROM attendance WHERE teacher_id='$teacher_id' AND date='$today'");

    if (mysqli_num_rows($check) > 0) {
        die("Attendance already marked!");
    }

    $image = $_POST['image'];
    $image = str_replace('data:image/png;base64,', '', $image);
    $image = str_replace(' ', '+', $image);

    $imageName = "uploads/" . time() . ".png";
    file_put_contents($imageName, base64_decode($image));

    $query = "INSERT INTO attendance (teacher_id, date, time, status, photo)
              VALUES ('$teacher_id', '$today', '$time', 'Present', '$imageName')";

    mysqli_query($conn, $query);

    header("Location: teacher_dashboard.php?success=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Camera Attendance</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/teacher_dashbord.css">
    <style>
        .camera-page-shell {
            width: 100%;
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 15px 30px;
        }

        .camera-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.15fr) minmax(280px, 0.85fr);
            gap: 24px;
            align-items: start;
        }

        .camera-live-card {
            padding: 28px;
        }

        .camera-live-title {
            margin-bottom: 8px;
            color: #1d3557;
        }

        .camera-live-text {
            margin: 0 0 22px;
            color: #5b6473;
            line-height: 1.7;
        }

        .camera-frame {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 20px;
        }

        .camera-pane {
            background: #f7fafc;
            border: 1px solid #d9e2ec;
            border-radius: 18px;
            padding: 16px;
        }

        .camera-pane h3 {
            margin-bottom: 12px;
            color: #143d59;
            font-size: 16px;
        }

        .camera-screen,
        .camera-canvas {
            width: 100%;
            min-height: 250px;
            object-fit: cover;
            border-radius: 14px;
            background: linear-gradient(135deg, #dbeafe, #eff6ff);
            border: 1px solid #cbd5e1;
        }

        .camera-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }

        .camera-button,
        .camera-submit {
            padding: 12px 18px;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .camera-button {
            background: #143d59;
            color: #ffffff;
        }

        .camera-submit {
            background: #0f766e;
            color: #ffffff;
        }

        .camera-button:hover,
        .camera-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(20, 61, 89, 0.16);
        }

        .camera-submit[disabled] {
            background: #9ca3af;
            cursor: not-allowed;
            box-shadow: none;
            transform: none;
        }

        .camera-hint {
            margin-top: 12px;
            color: #6b7280;
            font-size: 13px;
        }

        .camera-overview {
            position: sticky;
            top: 24px;
        }

        .camera-summary-card {
            background: linear-gradient(145deg, #143d59 0%, #1f6f8b 58%, #8ecae6 100%);
            color: #ffffff;
            border-radius: 22px;
            padding: 24px;
            box-shadow: 0 18px 40px rgba(20, 61, 89, 0.22);
        }

        .camera-summary-card h2,
        .camera-summary-card h3,
        .camera-summary-card p {
            color: #ffffff;
        }

        .camera-summary-card h2 {
            margin-bottom: 10px;
            font-size: 25px;
        }

        .camera-summary-card p {
            margin-bottom: 16px;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.88);
        }

        .camera-summary-meta {
            display: grid;
            gap: 12px;
            margin: 18px 0;
        }

        .camera-summary-box {
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.14);
        }

        .camera-summary-box span {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.72);
            margin-bottom: 6px;
        }

        .camera-summary-box strong {
            font-size: 18px;
            line-height: 1.4;
        }

        .camera-overview-list {
            display: grid;
            gap: 10px;
            margin-top: 18px;
        }

        .camera-overview-item {
            padding: 12px 14px;
            border-radius: 14px;
            background: rgba(8, 24, 37, 0.24);
            font-size: 14px;
            line-height: 1.6;
        }

        .camera-back-link {
            display: inline-flex;
            margin-top: 18px;
            color: #ffffff;
            text-decoration: none;
            font-weight: 700;
        }

        .camera-back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 920px) {
            .camera-layout {
                grid-template-columns: 1fr;
            }

            .camera-overview {
                position: static;
            }
        }

        @media (max-width: 640px) {
            .camera-frame {
                grid-template-columns: 1fr;
            }

            .camera-live-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <?php include("teacher_navbar.php"); ?>

    <div class="camera-page-shell">
        <div class="camera-layout">
            <div class="card camera-live-card">
                <h2 class="camera-live-title">Capture Selfie for Attendance</h2>
                <p class="camera-live-text">
                    Use your device camera to capture a clear live photo and submit attendance for today.
                    The preview panel helps you confirm the image before final submission.
                </p>

                <div class="camera-frame">
                    <div class="camera-pane">
                        <h3>Live Camera</h3>
                        <video id="video" class="camera-screen" width="300" height="250" autoplay playsinline></video>
                    </div>

                    <div class="camera-pane">
                        <h3>Captured Preview</h3>
                        <canvas id="canvas" class="camera-canvas" width="300" height="250"></canvas>
                    </div>
                </div>

                <form method="POST">
                    <input type="hidden" name="image" id="imageData">
                    <div class="camera-actions">
                        <button type="button" id="snap" class="camera-button">Capture Photo</button>
                        <button type="submit" name="submit" class="camera-submit" <?php echo $already_row ? 'disabled' : ''; ?>>
                            Submit Attendance
                        </button>
                    </div>
                    <p class="camera-hint">
                        Make sure your face is visible, the lighting is clear, and browser camera permission is allowed.
                    </p>
                </form>
            </div>

            <aside class="camera-overview">
                <div class="camera-summary-card">
                    <h2>Smart Overview</h2>
                 

                    <div class="camera-summary-meta">
                        <div class="camera-summary-box">
                            <span>Teacher</span>
                            <strong><?php echo isset($_SESSION['teacher_name']) ? $_SESSION['teacher_name'] : 'Teacher'; ?></strong>
                        </div>
                        <div class="camera-summary-box">
                            <span>Attendance Date And Time</span>
                            <strong><?php echo $today_display; ?></strong>
                            
                            <strong><?php echo $time_display; ?></strong>
                        </div>
                    
                        <div class="camera-summary-box">
                            <span>Status</span>
                            <strong><?php echo $already_row ? 'Already Marked' : 'Ready to Submit'; ?></strong>
                        </div>
                    </div>

                    <div class="camera-overview-list">
                        <div class="camera-overview-item">Open the camera and capture one clear selfie.</div>
                        <div class="camera-overview-item">Check the preview before submitting attendance.</div>
                        <div class="camera-overview-item">
                            <?php echo $already_row ? "Today's attendance has already been saved." : "Today's attendance is waiting for your live photo."; ?>
                        </div>
                    </div>

                    <a href="teacher_dashboard.php" class="camera-back-link">Back to Dashboard</a>
                </div>
            </aside>
        </div>
    </div>

    <script>
        navigator.mediaDevices.getUserMedia({ video: true })
            .then(stream => {
                document.getElementById("video").srcObject = stream;
            })
            .catch(() => {
                alert("Camera permission denied!");
            });

        document.getElementById("snap").addEventListener("click", function () {
            let canvas = document.getElementById("canvas");
            let context = canvas.getContext("2d");
            let video = document.getElementById("video");

            context.drawImage(video, 0, 0, 300, 250);

            let imageData = canvas.toDataURL("image/png");
            document.getElementById("imageData").value = imageData;
        });
    </script>
</body>

</html>
