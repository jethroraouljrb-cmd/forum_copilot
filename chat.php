<?php
session_start();
if(!isset($_SESSION['user'])) header('Location: auth/login.php');
require_once 'config/database.php';

$user = $_SESSION['user'];
if(!$user['faculte_id']) die('Veuillez d\'abord choisir une faculté');

// Handle delete message
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['delete_message'])){
    $message_id = $_POST['message_id'];
    // Verify the user owns this message
    $stmt = $pdo->prepare('DELETE FROM chat_messages WHERE id=? AND user_id=?');
    $stmt->execute([$message_id, $user['id']]);
    header('Location: chat.php');
    exit;
}

// Handle edit message
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['edit_message'])){
    $message_id = $_POST['message_id'];
    $new_content = $_POST['new_content'];
    // Verify the user owns this message
    $stmt = $pdo->prepare('UPDATE chat_messages SET content=? WHERE id=? AND user_id=?');
    $stmt->execute([$new_content, $message_id, $user['id']]);
    header('Location: chat.php');
    exit;
}

// get faculty name
$fac = $pdo->prepare('SELECT nom_faculte FROM facultes WHERE id=?');
$fac->execute([$user['faculte_id']]);
$faculty = $fac->fetch();

// post new message in chat
if($_SERVER['REQUEST_METHOD']=='POST' && isset($_POST['new_message'])){
    $stmt = $pdo->prepare('INSERT INTO chat_messages(content,user_id,faculte_id,created_at) VALUES(?,?,?,NOW())');
    $stmt->execute([$_POST['new_message'], $user['id'], $user['faculte_id']]);
    header('Location: chat.php');
    exit;
}

// fetch messages for this faculty only
$messages = $pdo->query('SELECT m.*, u.name, u.email, u.photo FROM chat_messages m 
    JOIN users u ON m.user_id=u.id 
    WHERE m.faculte_id='.$user['faculte_id'].' 
    ORDER BY m.created_at ASC')->fetchAll();

// Get current chat partner (last message sender or first user)
$chatPartner = null;
if(!empty($messages)){
    $lastMsg = end($messages);
    $chatPartner = [
        'name' => $lastMsg['name'],
        'photo' => $lastMsg['photo']
    ];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - <?=htmlspecialchars($faculty['nom_faculte'])?></title>
    <link rel="stylesheet" href="/forum_copilot/assets/css/style.css?v=2">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* WhatsApp Style - Reset global styles */
        body {
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: #e5ddd5;
            height: 100vh;
            overflow: hidden;
        }
        
        .whatsapp-container {
            display: flex;
            flex-direction: column;
            height: 100vh;
            max-width: 100%;
            margin: 0 auto;
            background: #efeae2;
        }
        
        /* WhatsApp Header */
        .wa-header {
            background: #006837;
            /* Vert sapin UCBC */
            color: white;
            padding: 0;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }
        
        .wa-header-main {
            display: flex;
            align-items: center;
            padding: 8px 10px;
            padding-top: max(8px, env(safe-area-inset-top));
        }
        
        .wa-back-btn {
            color: white;
            font-size: 20px;
            margin-right: 15px;
            cursor: pointer;
            text-decoration: none;
        }
        
        .wa-back-btn:hover {
            color: #dcf8c6;
        }
        
        .wa-header-info {
            display: flex;
            align-items: center;
            flex: 1;
        }
        
        .wa-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 12px;
            object-fit: cover;
            background: #ccc;
        }
        
        .wa-avatar-default {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 12px;
            background: #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: #666;
        }
        
        .wa-name-section {
            display: flex;
            flex-direction: column;
        }
        
        .wa-name {
            font-size: 16px;
            font-weight: 500;
        }
        
        .wa-status {
            font-size: 12px;
            color: #dcf8c6;
        }
        
        .wa-header-actions {
            display: flex;
            gap: 20px;
        }
        
        .wa-header-actions i {
            font-size: 20px;
            cursor: pointer;
            opacity: 0.9;
        }
        
        .wa-header-actions i:hover {
            opacity: 1;
        }
        
        /* Search Bar */
        .wa-search {
            background: #fff;
            padding: 8px 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .wa-search input {
            flex: 1;
            border: none;
            padding: 8px 12px;
            border-radius: 20px;
            background: #fff;
            font-size: 14px;
            outline: none;
        }
        
        /* Security Message Bar */
        .wa-security {
            background: #dcf8c6;
            padding: 8px 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            color: #333;
        }
        
        .wa-security i {
            color: #128c7e;
            font-size: 14px;
        }
        
        .wa-security-text {
            flex: 1;
        }
        
        .wa-security-lock {
            color: #128c7e;
        }
        
        /* Message Area */
        .wa-messages {
            flex: 1;
            overflow-y: auto;
            padding: 10px 5%;
            background-image: url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAiIGhlaWdodD0iMjAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHBhdGggZD0iTTEgMWgydjJIMVYzSDB6IiBmaWxsPSIjZmZmIiBmaWxsLW9wYWNpdHk9IjAuMSIvPjwvc3ZnPg==');
            background-repeat: repeat;
        }
        
        .wa-date-badge {
            background: #dcf8c6;
            color: #555;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 12px;
            text-align: center;
            margin: 15px auto;
            display: inline-block;
            box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }
        
        .wa-date-center {
            text-align: center;
        }
        
        /* Message Bubbles */
        .wa-message {
            display: flex;
            margin-bottom: 2px;
            position: relative;
        }
        
        .wa-message.sent {
            justify-content: flex-end;
        }
        
        .wa-message.received {
            justify-content: flex-start;
        }
        
        .wa-bubble {
            max-width: 75%;
            padding: 6px 9px;
            border-radius: 7.5px;
            position: relative;
            word-wrap: break-word;
            font-size: 14.2px;
            line-height: 19px;
            box-shadow: 0 1px 0.5px rgba(0,0,0,0.13);
        }
        
        .wa-message.sent .wa-bubble {
            background: #40B3A2;
            /* Vert d'eau UCBC */
            border-top-right-radius: 0;
            color: white;
        }
        
        .wa-message.received .wa-bubble {
            background: #fff;
            border-top-left-radius: 0;
        }
        
        .wa-bubble-text {
            margin-bottom: 4px;
            white-space: pre-wrap;
        }
        
        .wa-bubble-meta {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 4px;
        }
        
        .wa-bubble-time {
            font-size: 11px;
            color: rgba(255,255,255,0.7);
        }
        
        .wa-bubble-status {
            font-size: 12px;
            color: rgba(255,255,255,0.7);
        }
        
        /* Message Menu (Edit/Delete) */
        .wa-msg-menu {
            position: absolute;
            top: -5px;
            background: #fff;
            border-radius: 50%;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            cursor: pointer;
            z-index: 10;
        }
        
        .wa-message.sent .wa-msg-menu {
            right: -35px;
        }
        
        .wa-message.received .wa-msg-menu {
            left: -35px;
        }
        
        .wa-msg-menu i {
            color: #555;
            font-size: 14px;
        }
        
        .wa-msg-dropdown {
            position: absolute;
            top: 25px;
            background: #fff;
            border-radius: 3px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.25);
            z-index: 100;
            display: none;
            min-width: 150px;
        }
        
        .wa-message.sent .wa-msg-dropdown {
            right: -35px;
        }
        
        .wa-message.received .wa-msg-dropdown {
            left: -35px;
        }
        
        .wa-msg-dropdown.show {
            display: block;
        }
        
        .wa-msg-dropdown button {
            display: block;
            width: 100%;
            padding: 10px 15px;
            text-align: left;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 14px;
            color: #333;
        }
        
        .wa-msg-dropdown button:hover {
            background: #f0f0f0;
        }
        
        /* Edit Form */
        .wa-edit-form {
            display: none;
            background: #fff;
            padding: 10px;
            border-radius: 7.5px;
            margin-top: 5px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .wa-edit-form.show {
            display: block;
        }
        
        .wa-edit-form textarea {
            width: 100%;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 8px;
            resize: none;
            font-family: inherit;
            font-size: 14px;
        }
        
        .wa-edit-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 8px;
        }
        
        .wa-edit-actions button {
            padding: 6px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
        }
        
        .wa-btn-cancel {
            background: #ddd;
            color: #333;
        }
        
        .wa-btn-save {
            background: #00a884;
            color: white;
        }
        
        /* Input Area */
        .wa-input-area {
            background: #f0f0f0;
            padding: 8px 10px;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
            padding-bottom: max(8px, env(safe-area-inset-bottom));
        }
        
        .wa-input-area i {
            font-size: 22px;
            color: #888;
            cursor: pointer;
            padding: 8px;
        }
        
        .wa-input-area i:hover {
            color: #555;
        }
        
        .wa-input-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            background: #fff;
            border-radius: 20px;
            padding: 8px 12px;
        }
        
        .wa-input-wrapper input {
            flex: 1;
            border: none;
            outline: none;
            font-size: 15px;
            background: transparent;
        }
        
        .wa-send-btn {
            background: #006837;
            /* Vert sapin UCBC */
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s;
        }
        
        .wa-send-btn:hover {
            background: #F7941D;
            /* Jaune orangé UCBC */
        }
        
        .wa-send-btn i {
            color: white;
            font-size: 18px;
            padding: 0;
        }
        
        /* Quick Actions */
        .wa-quick-actions {
            display: flex;
            gap: 15px;
            margin-bottom: 10px;
        }
        
        .wa-quick-actions a {
            color: #006837;
            /* Vert sapin UCBC */
            text-decoration: none;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .wa-quick-actions a:hover {
            color: #F7941D;
            /* Jaune orangé UCBC */
        }
        
        /* Mobile Responsive - Optimisé pour téléphone */
        @media (max-width: 600px) {
            .wa-bubble {
                max-width: 85%;
            }
            
            .wa-messages {
                padding: 8px 3%;
            }
            
            /* Masquer la barre de recherche sur mobile */
            .wa-search {
                display: none;
            }
            
            /* Masquer le message de sécurité sur mobile */
            .wa-security {
                display: none;
            }
            
            /* Réduire la hauteur du header sur mobile */
            .wa-header-main {
                padding: 10px 12px;
                padding-top: max(10px, env(safe-area-inset-top));
            }
            
            .wa-avatar, .wa-avatar-default {
                width: 36px;
                height: 36px;
            }
            
            .wa-name {
                font-size: 14px;
            }
            
            .wa-status {
                font-size: 11px;
            }
            
            /* Quick actions - moins d'espacement sur mobile */
            .wa-quick-actions {
                margin-bottom: 8px;
                gap: 10px;
            }
            
            .wa-quick-actions a {
                font-size: 12px;
                padding: 4px 8px;
                background: rgba(0, 104, 55, 0.1);
                border-radius: 15px;
            }
            
            /* Zone de saisie fixe en bas sur mobile */
            .wa-input-area {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                z-index: 100;
                padding: 10px;
                padding-bottom: max(10px, env(safe-area-inset-bottom));
                box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            }
            
            /* Ajouter du padding au messages pour éviter que le dernier message soit caché par l'input */
            .wa-messages {
                padding-bottom: 70px;
            }
            
            /* Réduire la taille des bulles sur mobile */
            .wa-bubble {
                padding: 5px 8px;
                font-size: 13.5px;
                line-height: 18px;
            }
            
            /* Avatar plus petit dans les messages */
            .wa-bubble-sender {
                font-size: 11px !important;
            }
        }
        
        /* Très petit écran */
        @media (max-width: 360px) {
            .wa-quick-actions a {
                font-size: 11px;
            }
            
            .wa-quick-actions a i {
                font-size: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="whatsapp-container">
        <!-- WhatsApp Header -->
        <div class="wa-header">
            <div class="wa-header-main">
                <a href="dashboard.php" class="wa-back-btn">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div class="wa-header-info">
                    <?php if($user['photo']): ?>
                        <img src="<?=htmlspecialchars($user['photo'])?>" alt="photo" class="wa-avatar">
                    <?php else: ?>
                        <div class="wa-avatar-default"><?=strtoupper(substr($user['name'], 0, 1))?></div>
                    <?php endif; ?>
                    <div class="wa-name-section">
                        <span class="wa-name"><?=htmlspecialchars($faculty['nom_faculte'])?></span>
                        <span class="wa-status">online</span>
                    </div>
                </div>
                <div class="wa-header-actions">
                </div>
            </div>
        </div>
    
        
        <!-- Messages Area -->
        <div class="wa-messages" id="wa-messages">
            <!-- Quick Actions -->
            <div class="wa-quick-actions">
                <a href="faculty_members.php"><i class="fas fa-users"></i> Membres</a>
                <a href="contact_admin.php"><i class="fas fa-envelope"></i> Contacter Admin</a>
            </div>
            
            <?php 
            $currentDate = '';
            foreach($messages as $m): 
                $msgDate = date('d/m/Y', strtotime($m['created_at']));
                $msgTime = date('H:i', strtotime($m['created_at']));
                
                // Show date badge if different from previous
                if($msgDate != $currentDate):
                    $currentDate = $msgDate;
                    $displayDate = '';
                    if($msgDate == date('d/m/Y')) $displayDate = 'AUJOURD\'HUI';
                    elseif($msgDate == date('d/m/Y', strtotime('-1 day'))) $displayDate = 'HIER';
                    else $displayDate = $msgDate;
            ?>
                <div class="wa-date-center">
                    <div class="wa-date-badge"><?=$displayDate?></div>
                </div>
                <?php endif; ?>
                
                <?php $isSent = ($m['user_id'] == $user['id']); ?>
                <div class="wa-message <?=$isSent ? 'sent' : 'received'?>" data-msg-id="<?=$m['id']?>">
                    <div class="wa-bubble">
                        <?php if(!$isSent): ?>
                            <div class="wa-bubble-sender" style="font-size: 12px; color: #128c7e; font-weight: 600; margin-bottom: 2px;">
                                <?=htmlspecialchars($m['name'])?>
                            </div>
                        <?php endif; ?>
                        <div class="wa-bubble-text"><?=nl2br(htmlspecialchars($m['content']))?></div>
                        <div class="wa-bubble-meta">
                            <span class="wa-bubble-time"><?=$msgTime?></span>
                            <?php if($isSent): ?>
                                <span class="wa-bubble-status"><i class="fas fa-check"></i></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php if($isSent): ?>
                    <div class="wa-msg-menu" onclick="toggleDropdown(<?=$m['id']?>)">
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="wa-msg-dropdown" id="dropdown-<?=$m['id']?>">
                        <button onclick="showEditForm(<?=$m['id']?>)"><i class="fas fa-edit"></i> Modifier</button>
                        <form method="post" onsubmit="return confirm('Voulez-vous vraiment supprimer ce message?');" style="margin: 0;">
                            <input type="hidden" name="message_id" value="<?=$m['id']?>">
                            <button type="submit" name="delete_message" style="width: 100%;"><i class="fas fa-trash"></i> Supprimer</button>
                        </form>
                    </div>
                    <div id="edit-form-<?=$m['id']?>" class="wa-edit-form">
                        <form method="post">
                            <input type="hidden" name="message_id" value="<?=$m['id']?>">
                            <textarea name="new_content" rows="2" required><?=htmlspecialchars($m['content'])?></textarea>
                            <div class="wa-edit-actions">
                                <button type="button" onclick="hideEditForm(<?=$m['id']?>)" class="wa-btn-cancel">Annuler</button>
                                <input type="submit" name="edit_message" value="Enregistrer" class="wa-btn-save">
                            </div>
                        </form>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Input Area -->
        <form method="post" class="wa-input-area">
            <div class="wa-input-wrapper">
                <input type="text" name="new_message" placeholder="Tapez un message..." required autocomplete="off">
            </div>
            <button type="submit" class="wa-send-btn">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </div>

    <script>
        // Scroll to bottom on load
        document.addEventListener('DOMContentLoaded', function() {
            var messagesContainer = document.getElementById('wa-messages');
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        });
        
        function toggleDropdown(msgId) {
            var dropdown = document.getElementById('dropdown-' + msgId);
            // Close all other dropdowns
            document.querySelectorAll('.wa-msg-dropdown').forEach(function(d) {
                if (d !== dropdown) d.classList.remove('show');
            });
            dropdown.classList.toggle('show');
        }
        
        function showEditForm(msgId) {
            document.getElementById('dropdown-' + msgId).classList.remove('show');
            document.getElementById('edit-form-' + msgId).classList.add('show');
        }
        
        function hideEditForm(msgId) {
            document.getElementById('edit-form-' + msgId).classList.remove('show');
        }
        
        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.wa-msg-menu') && !e.target.closest('.wa-msg-dropdown')) {
                document.querySelectorAll('.wa-msg-dropdown').forEach(function(d) {
                    d.classList.remove('show');
                });
            }
        });
        
        // Auto-resize textarea (if needed for edit form)
        document.querySelectorAll('.wa-edit-form textarea').forEach(function(textarea) {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
        });
    </script>
</body>
</html>
