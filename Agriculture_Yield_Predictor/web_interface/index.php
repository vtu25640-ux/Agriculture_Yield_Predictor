<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AP Agriculture Yield Predictor</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">

        <div class="header">
            <h1>🌾 Andhra Pradesh Agriculture Yield Predictor</h1>
            <p>Predict crop yield using machine learning based on environmental factors</p>
        </div>

        <form action="predict.php" method="POST" id="predictionForm" class="card">

            <div class="form-row">
                <div class="form-group">
                    <label class="required">Select District</label>
                    <select name="district" required>
                        <option value="">Choose District</option>

                        <!-- All 26 New Andhra Pradesh Districts -->
                        <option>Anakapalli</option>
                        <option>Alluri Sitarama Raju</option>
                        <option>Amalapuram</option>
                        <option>Anantapuramu</option>
                        <option>Annamayya</option>
                        <option>Bapatla</option>
                        <option>Chittoor</option>
                        <option>Dr. B.R. Ambedkar Konaseema</option>
                        <option>East Godavari</option>
                        <option>Eluru</option>
                        <option>Guntur</option>
                        <option>Kadapa</option>
                        <option>Kakinada</option>
                        <option>Krishna</option>
                        <option>Kurnool</option>
                        <option>Nandyal</option>
                        <option>Nellore</option>
                        <option>NTR District</option>
                        <option>Palnadu</option>
                        <option>Parvathipuram Manyam</option>
                        <option>Prakasam</option>
                        <option>Srikakulam</option>
                        <option>Tirupati</option>
                        <option>Visakhapatnam</option>
                        <option>Vizianagaram</option>
                        <option>West Godavari</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="required">Select Crop</label>
                    <select name="crop" required>
                        <option value="">Choose Crop</option>
                        <option>Rice</option>
                        <option>Sugar Cane</option>
                        <option>Banana</option>
                        <option>Ground Nut</option>
                        <option>Cotton</option>
                        <option>Sunflower</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="required">Rainfall (mm)</label>
                    <input type="number" name="rainfall" step="0.1" min="300" max="2000" placeholder="300–2000 mm" required>
                    <small>Typical range: 300–2000 mm</small>
                </div>

                <div class="form-group">
                    <label class="required">Temperature (°C)</label>
                    <input type="number" name="temperature" step="0.1" min="15" max="40" placeholder="15–40°C" required>
                    <small>Optimal: 20–37°C</small>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="required">Soil pH</label>
                    <input type="number" name="soil_ph" step="0.1" min="4" max="9" placeholder="4.0–9.0" required>
                    <small>Most crops prefer 5.5–7.5</small>
                </div>

                <div class="form-group">
                    <label class="required">Fertilizer (kg/hectare)</label>
                    <input type="number" name="fertilizer" step="0.1" min="50" max="500" placeholder="50–500 kg/ha" required>
                    <small>Typical usage: 50–500 kg/ha</small>
                </div>
            </div>

            <div class="form-group">
                <label class="required">Year</label>
                <input type="number" name="year" min="2024" max="2030" placeholder="Enter year" required>
            </div>

            <button type="submit" class="submit-btn">Predict Yield</button>
        </form>

    </div>
</body>
</html>
