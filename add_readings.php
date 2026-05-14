<?php
session_start();
include("../config.php");

// Check if patient is logged in
if(!isset($_SESSION['patient_id'])){
    header("Location: login.php");
    exit;
}

$patient_id = $_SESSION['patient_id'];

// Fetch patient info for display
$patient_query = "SELECT * FROM patients WHERE id='$patient_id'";
$patient_result = mysqli_query($conn, $patient_query);
$patient_data = mysqli_fetch_assoc($patient_result);

$pname   = $patient_data['name'] ?? 'Unknown';
$page    = $patient_data['age'] ?? 'N/A';
$pgender = $patient_data['gender'] ?? 'N/A';

$msg = '';

// Check if form submitted
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    // Check if IoT readings are sent
    $temperature  = $_POST['temperature'] ?? null;
    $heart_rate   = $_POST['heart_rate'] ?? null;
    $oxygen_level = $_POST['oxygen_level'] ?? null;
    $symptoms     = $_POST['symptoms'] ?? '';

    // Validate input: at least one reading must be provided
    if($temperature !== null && $heart_rate !== null && $oxygen_level !== null){
        $status = 'Pending';
        $ai_advice = '';

        // Insert into database
        $insert_query = "INSERT INTO readings (patient_id, temperature, heart_rate, oxygen_level, symptoms, status, ai_advice)
                         VALUES ('$patient_id', '$temperature', '$heart_rate', '$oxygen_level', '$symptoms', '$status', '$ai_advice')";
        if(mysqli_query($conn, $insert_query)){
            $msg = "Reading added successfully!";
        } else {
            $msg = "Database error: " . mysqli_error($conn);
        }
    } else {
        $msg = "Please provide all readings manually or connect IoT device.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connect Health Device - MediTrack Pro</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            margin: 0;
        }
        .container {
            max-width: 600px;
            margin: 30px auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        h1 { color: #667eea; text-align: center; }
        .device-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        .readings {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        .reading-box {
            background: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .reading-box h3 {
            margin: 0 0 10px 0;
            color: #667eea;
            font-size: 14px;
        }
        .reading-box .value {
            font-size: 28px;
            font-weight: bold;
            color: #333;
        }
        .reading-box .unit {
            font-size: 12px;
            color: #999;
        }
        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin: 10px 0;
            transition: all 0.3s;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        button:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
        }
        .status {
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            text-align: center;
            font-weight: 500;
        }
        .status.success { background: #d4edda; color: #155724; }
        .status.error { background: #f8d7da; color: #721c24; }
        .status.info { background: #d1ecf1; color: #0c5460; }
        .manual-input {
            margin-top: 20px;
            padding: 20px;
            background: #fff3cd;
            border-radius: 8px;
            border-left: 4px solid #ffc107;
        }
        .form-group {
            margin: 15px 0;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔌 Connect Health Device</h1>
        
        <div id="status" class="status info" style="display:none;"></div>

        <div class="device-card">
            <h3>📱 Bluetooth Health Devices</h3>
            <p>Connect via Web Bluetooth API (Chrome/Edge required)</p>
            <button id="connectBluetooth" onclick="connectBluetoothDevice()">
                🔵 Connect Bluetooth Device
            </button>
        </div>

        <div class="device-card">
            <h3>📷 Camera-Based Reading</h3>
            <p>Use device camera for QR code or visual reading</p>
            <button onclick="startCamera()">📸 Scan Device Display</button>
        </div>

        <div class="device-card">
            <h3>🔗 USB/Serial Device</h3>
            <p>Connect via Web Serial API (Chrome required)</p>
            <button onclick="connectSerialDevice()">🔌 Connect USB Device</button>
        </div>

        <div id="readingsDisplay" style="display:none;">
            <h2>📊 Current Readings</h2>
            <div class="readings">
                <div class="reading-box">
                    <h3>🌡️ Temperature</h3>
                    <div class="value" id="tempValue">--</div>
                    <div class="unit">°C</div>
                </div>
                <div class="reading-box">
                    <h3>❤️ Heart Rate</h3>
                    <div class="value" id="hrValue">--</div>
                    <div class="unit">bpm</div>
                </div>
                <div class="reading-box">
                    <h3>💨 SpO2</h3>
                    <div class="value" id="spo2Value">--</div>
                    <div class="unit">%</div>
                </div>
            </div>
            <button onclick="submitReadings()" style="margin-top: 20px;">
                ✅ Submit to System
            </button>
        </div>

        <div class="manual-input">
            <h3>⌨️ Manual Entry (If device not supported)</h3>
            <div class="form-group">
                <label>Temperature (°C)</label>
                <input type="number" step="0.1" id="manualTemp" placeholder="36.5">
            </div>
            <div class="form-group">
                <label>Heart Rate (bpm)</label>
                <input type="number" id="manualHR" placeholder="75">
            </div>
            <div class="form-group">
                <label>Oxygen Level (%)</label>
                <input type="number" id="manualSpO2" placeholder="98">
            </div>
            <button onclick="submitManual()">📝 Submit Manual Readings</button>
        </div>

        <a href="dashboard.php" style="display:block;text-align:center;margin-top:20px;color:#667eea;text-decoration:none;font-weight:600;">
            ← Back to Dashboard
        </a>
    </div>

    <script>
        let deviceData = {
            temperature: null,
            heartRate: null,
            spo2: null
        };

        // Web Bluetooth API for BLE devices
        async function connectBluetoothDevice() {
            try {
                showStatus('Searching for Bluetooth devices...', 'info');
                
                // Request Bluetooth device
                const device = await navigator.bluetooth.requestDevice({
                    acceptAllDevices: true,
                    optionalServices: [
                        'heart_rate',
                        'health_thermometer',
                        '00001809-0000-1000-8000-00805f9b34fb', // Health Thermometer
                        '0000180d-0000-1000-8000-00805f9b34fb'  // Heart Rate
                    ]
                });

                showStatus('Connecting to ' + device.name + '...', 'info');
                const server = await device.gatt.connect();
                
                // Get Heart Rate Service
                try {
                    const hrService = await server.getPrimaryService('heart_rate');
                    const hrChar = await hrService.getCharacteristic('heart_rate_measurement');
                    await hrChar.startNotifications();
                    hrChar.addEventListener('characteristicvaluechanged', handleHeartRate);
                } catch (e) {
                    console.log('Heart rate not available');
                }

                // Get Temperature Service
                try {
                    const tempService = await server.getPrimaryService('health_thermometer');
                    const tempChar = await tempService.getCharacteristic('temperature_measurement');
                    await tempChar.startNotifications();
                    tempChar.addEventListener('characteristicvaluechanged', handleTemperature);
                } catch (e) {
                    console.log('Temperature not available');
                }

                showStatus('✅ Device connected successfully!', 'success');
                document.getElementById('readingsDisplay').style.display = 'block';

            } catch (error) {
                showStatus('❌ Error: ' + error.message, 'error');
                console.error(error);
            }
        }

        function handleHeartRate(event) {
            const value = event.target.value;
            const heartRate = value.getUint8(1);
            deviceData.heartRate = heartRate;
            document.getElementById('hrValue').textContent = heartRate;
        }

        function handleTemperature(event) {
            const value = event.target.value;
            // Temperature in Celsius (IEEE 11073 format)
            const temp = value.getUint32(1, true) / 10;
            deviceData.temperature = temp;
            document.getElementById('tempValue').textContent = temp.toFixed(1);
        }

        // Web Serial API for USB devices
        async function connectSerialDevice() {
            try {
                if (!('serial' in navigator)) {
                    showStatus('❌ Web Serial API not supported. Use Chrome/Edge.', 'error');
                    return;
                }

                const port = await navigator.serial.requestPort();
                await port.open({ baudRate: 9600 });

                const reader = port.readable.getReader();
                showStatus('✅ USB device connected!', 'success');
                document.getElementById('readingsDisplay').style.display = 'block';

                // Read data continuously
                while (true) {
                    const { value, done } = await reader.read();
                    if (done) break;
                    
                    const text = new TextDecoder().decode(value);
                    parseSerialData(text);
                }
            } catch (error) {
                showStatus('❌ Error: ' + error.message, 'error');
            }
        }

        function parseSerialData(data) {
            // Parse device-specific format
            // Example: "TEMP:36.5,HR:75,SPO2:98"
            const tempMatch = data.match(/TEMP:([\d.]+)/);
            const hrMatch = data.match(/HR:(\d+)/);
            const spo2Match = data.match(/SPO2:(\d+)/);

            if (tempMatch) {
                deviceData.temperature = parseFloat(tempMatch[1]);
                document.getElementById('tempValue').textContent = deviceData.temperature.toFixed(1);
            }
            if (hrMatch) {
                deviceData.heartRate = parseInt(hrMatch[1]);
                document.getElementById('hrValue').textContent = deviceData.heartRate;
            }
            if (spo2Match) {
                deviceData.spo2 = parseInt(spo2Match[1]);
                document.getElementById('spo2Value').textContent = deviceData.spo2;
            }
        }

        // Camera scanning (for QR codes or OCR)
       async function startCamera() {
    try {
        const videoContainer = document.createElement('div');
        videoContainer.innerHTML = `
            <video id="cameraPreview" autoplay playsinline style="
                width:100%; 
                max-width:400px; 
                border-radius:10px; 
                margin-top:15px; 
                box-shadow:0 5px 15px rgba(0,0,0,0.3);
            "></video>
            <button onclick="stopCamera()" style="
                margin-top:10px;
                padding:10px 20px;
                background:#ff4b5c;
                border:none;
                border-radius:5px;
                color:white;
                font-weight:600;
                cursor:pointer;
            ">⏹ Stop Camera</button>
        `;

        document.querySelector('.device-card:nth-of-type(2)').appendChild(videoContainer);

        const stream = await navigator.mediaDevices.getUserMedia({ video: true });
        const video = document.getElementById('cameraPreview');
        video.srcObject = stream;
        window.currentCameraStream = stream;

        showStatus('📸 Camera started successfully! You can now scan your device display.', 'success');
    } catch (error) {
        showStatus('❌ Camera access denied or unavailable.', 'error');
        console.error(error);
    }
}

function stopCamera() {
    if (window.currentCameraStream) {
        window.currentCameraStream.getTracks().forEach(track => track.stop());
        document.getElementById('cameraPreview').remove();
        showStatus('📷 Camera stopped.', 'info');
    }
}


        // Submit readings to PHP backend
        async function submitReadings() {
            if (!deviceData.temperature || !deviceData.heartRate || !deviceData.spo2) {
                showStatus('❌ Please wait for all readings to be captured', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('temperature', deviceData.temperature);
            formData.append('heart_rate', deviceData.heartRate);
            formData.append('oxygen_level', deviceData.spo2);
            formData.append('age', '<?php echo $_SESSION["age"] ?? 25; ?>');
            formData.append('gender', '<?php echo $_SESSION["gender"] ?? "Other"; ?>');

            try {
                const response = await fetch('submit_reading.php', {
                    method: 'POST',
                    body: formData
                });

                if (response.ok) {
                    showStatus('✅ Readings submitted successfully!', 'success');
                    setTimeout(() => window.location.href = 'dashboard.php', 2000);
                } else {
                    showStatus('❌ Submission failed', 'error');
                }
            } catch (error) {
                showStatus('❌ Network error: ' + error.message, 'error');
            }
        }

        // Manual entry submission
        function submitManual() {
            const temp = parseFloat(document.getElementById('manualTemp').value);
            const hr = parseInt(document.getElementById('manualHR').value);
            const spo2 = parseInt(document.getElementById('manualSpO2').value);

            if (!temp || !hr || !spo2) {
                showStatus('❌ Please fill all fields', 'error');
                return;
            }

            deviceData = { temperature: temp, heartRate: hr, spo2: spo2 };
            submitReadings();
        }

        function showStatus(message, type) {
            const statusDiv = document.getElementById('status');
            statusDiv.textContent = message;
            statusDiv.className = 'status ' + type;
            statusDiv.style.display = 'block';
        }
    </script>
</body>
</html>