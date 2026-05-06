<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_forum_1.css">
    <title>Form1</title>
</head>
<body>
    <h2>Good Vibes Form</h2>
<div class="form-container">

  <form action = "submit.php" method="POST">
    <p>Tell us something positive that happened to you today.</p>
    <div class="form-group">
      <label for="name">Name:</label>
      <input type="text" id="name" name="name" placeholder="Enter your name">
    </div>

    <div class="form-group">
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" placeholder="Enter your email address">
    </div>

    <div class="form-group">
      <label for="scale">On a scale of 1-10, how good was it?</label>
      <input type="number" id="scale" name="scale" min="1" max="10" placeholder="Enter a number between 1 and 10">
    </div>

    <div class="form-group">
      <label for="place">Where did it happen?</label>
      <select id="place" name="place">
        <option value="home">At home</option>
        <option value="work">At work</option>
        <option value="outdoors">Outdoors</option>
        <option value="other">Other</option>
      </select>
    </div>

    <div class="form-group">
      <label>At what time of day did it happen?</label>
      <div class="radio-group">
        <label><input type="radio" name="time_of_day" value="morning"> Morning</label>
        <label><input type="radio" name="time_of_day" value="afternoon"> Afternoon</label>
        <label><input type="radio" name="time_of_day" value="evening"> Evening</label>
      </div>
    </div>

    <div class="form-group">
      <label>What emotions did you experience?<br>(Select all that apply)</label>
      <div class="checkbox-group">
        <label><input type="checkbox" name="emotions[]" value="excited"> Excited</label>
        <label><input type="checkbox" name="emotions[]" value="humbled"> Humbled</label>
        <label><input type="checkbox" name="emotions[]" value="elated"> Elated</label>
        <label><input type="checkbox" name="emotions[]" value="loved"> Loved</label>
        <label><input type="checkbox" name="emotions[]" value="enthusiastic"> Enthusiastic</label>
      </div>
    </div>

    <div class="form-group">
      <label for="experience">Please describe your positive experience.</label>
      <textarea id="experience" name="experience" placeholder="Enter your experience here..."></textarea>
    </div>

    <button type="submit" class="submit-btn">Submit</button>
  </form>
</div>
    
</body>
</html>