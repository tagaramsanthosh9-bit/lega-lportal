<?php
require_once 'db.php';
$page_title = "Legal AI Chatbot | Legal Help Portal";

// Generate or retrieve session ID
if (!isset($_SESSION['chat_session_id'])) {
    $_SESSION['chat_session_id'] = uniqid('chat_');
}
$session_id = $_SESSION['chat_session_id'];

// Handle AJAX request for bot reply
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    $question = $conn->real_escape_string($_POST['question']);
    
    // Save user message
    $stmt = $conn->prepare("INSERT INTO chat_history (session_id, message, is_bot) VALUES (?, ?, 0)");
    $stmt->bind_param("ss", $session_id, $question);
    $stmt->execute();
    
    // Search FAQ in database
    $sql = "SELECT answer FROM faq WHERE question LIKE ? OR keyword LIKE ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $search_term = "%$question%";
    $stmt->bind_param("ss", $search_term, $search_term);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $reply = $row['answer'];
    } else {
        $reply = "I'm not certain. Please consult a legal professional or rephrase your question. I can help with basic rights, court procedures, legal terms like bail, divorce, RTI, writ petitions, etc.";
    }
    
    // Save bot reply
    $stmt = $conn->prepare("INSERT INTO chat_history (session_id, message, is_bot) VALUES (?, ?, 1)");
    $stmt->bind_param("ss", $session_id, $reply);
    $stmt->execute();
    
    echo json_encode(['reply' => $reply]);
    exit;
}

// Get recent chat history
$history = getRecords("SELECT message, is_bot, created_at FROM chat_history WHERE session_id = ? ORDER BY created_at ASC LIMIT 50", [$session_id], "s");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/chatbot.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php include 'components/navbar.php'; ?>
    
    <main class="chatbot-container">
        <div class="chat-header">
            <h2><i class="fas fa-robot"></i> Legal Assistant AI</h2>
            <p>Ask any legal question (not a substitute for lawyer advice)</p>
        </div>
        <div class="chat-messages" id="chat-messages">
            <?php if(empty($history)): ?>
                <div class="message bot">Hello! I'm your legal assistant. Ask me about rights, procedures, or legal terms.</div>
            <?php else: ?>
                <?php foreach($history as $msg): ?>
                    <div class="message <?php echo $msg['is_bot'] ? 'bot' : 'user'; ?>">
                        <?php echo htmlspecialchars($msg['message']); ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="chat-input-area">
            <input type="text" id="user-input" placeholder="e.g., What is a writ petition?" autocomplete="off">
            <button id="send-btn"><i class="fas fa-paper-plane"></i></button>
        </div>
        <div class="disclaimer">*For informational purposes only. Not legal advice.</div>
    </main>
    
    <?php include 'components/footer.php'; ?>
    <script src="js/chatbot.js"></script>
</body>
</html>