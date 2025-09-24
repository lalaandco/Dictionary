<?php
include 'config.php';  // Include database connection

$results = null;
$error = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $keyword = trim($_POST['keyword']);
    if (!empty($keyword)) {
        $stmt = $pdo->prepare("SELECT * FROM dictionary WHERE word = ?");
        $stmt->execute([$keyword]);
        $results = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$results) {
            $error = "Word not found in the dictionary.";
        }
    } else {
        $error = "Please enter a keyword.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Mini Dictionary</title>
</head>
<body>
    <h1>Mini Dictionary</h1>
    
    <form method="POST" action="">
        <label for="keyword">Enter a keyword (e.g., happy):</label><br><br>
        <input type="text" id="keyword" name="keyword" placeholder="Type a word..." value="<?php echo isset($_POST['keyword']) ? htmlspecialchars($_POST['keyword']) : ''; ?>" required>
        <button type="submit">Search</button>
    </form>
    
    <?php if ($error): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div id="results" class="results <?php echo $results ? 'show' : ''; ?>">
        <?php if ($results): ?>
            <div class="field">
                <label>Word:</label>
                <h2><?php echo htmlspecialchars($results['word']); ?></h2>
                <button class="pronounce-btn" onclick="pronounceWord('<?php echo $results['word']; ?>')">Pronounce</button>
            </div>
            
            <div class="field">
                <label>Meaning:</label>
                <p><?php echo nl2br(htmlspecialchars($results['meaning'])); ?></p>
            </div>
            
            <?php if ($results['synonyms']): ?>
                <div class="field">
                    <label>Synonyms:</label>
                    <p><?php echo htmlspecialchars($results['synonyms']); ?></p>
                </div>
            <?php endif; ?>
            
            <?php if ($results['antonyms']): ?>
                <div class="field">
                    <label>Antonyms:</label>
                    <p><?php echo htmlspecialchars($results['antonyms']); ?></p>
                </div>
            <?php endif; ?>
            
            <?php if ($results['related_words']): ?>
                <div class="field">
                    <label>Related Words:</label>
                    <p><?php echo htmlspecialchars($results['related_words']); ?></p>
                </div>
            <?php endif; ?>
            
            <div class="image-container">
                <label>Related Image:</label>
                <button onclick="fetchImage('<?php echo $results['word']; ?>')">Load Image</button>
                <div id="image-result"></div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Pronunciation using Web Speech API (works in modern browsers)
        function pronounceWord(word) {
            if ('speechSynthesis' in window) {
                const utterance = new SpeechSynthesisUtterance(word);
                utterance.lang = 'en-US';
                speechSynthesis.speak(utterance);
            } else {
                alert('Pronunciation not supported in this browser.');
            }
        }
        
        // Fetch related image from Unsplash API (free, no API key needed for basic use)
        function fetchImage(keyword) {
            const apiUrl = `https://source.unsplash.com/400x300/?${encodeURIComponent(keyword)}`;
            document.getElementById('image-result').innerHTML = `<img src="${apiUrl}" alt="Related to ${keyword}" onerror="this.style.display='none'">`;
        }
        
        // Auto-show results if PHP found something
        document.addEventListener('DOMContentLoaded', function() {
            const resultsDiv = document.getElementById('results');
            if (resultsDiv.classList.contains('show')) {
                resultsDiv.scrollIntoView({ behavior: 'smooth' });
            }
        });
    </script>
</body>
</html>
