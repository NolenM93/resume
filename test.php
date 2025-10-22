<?php
// Simple test file to verify PHP installation and configuration

header('Content-Type: text/html; charset=UTF-8');

// Test if config file exists and is readable
$configExists = file_exists('config.php');
$configReadable = $configExists && is_readable('config.php');

// Test if we can load the configuration
$configLoaded = false;
$configData = null;
if ($configReadable) {
    try {
        $configData = include 'config.php';
        $configLoaded = is_array($configData);
    } catch (Exception $e) {
        $configError = $e->getMessage();
    }
}

// Get PHP version and other info
$phpVersion = phpversion();
$serverSoftware = $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown';
$documentRoot = $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown';
$currentTime = date('Y-m-d H:i:s');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume Website - System Test</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 800px;
            margin: 0 auto;
            padding: 2rem;
            background-color: #f8fafc;
        }
        .container {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #667eea;
            margin-bottom: 1.5rem;
        }
        h2 {
            color: #4a5568;
            margin-top: 2rem;
            margin-bottom: 1rem;
        }
        .status {
            padding: 1rem;
            border-radius: 6px;
            margin: 1rem 0;
        }
        .success {
            background-color: #f0fff4;
            border: 1px solid #68d391;
            color: #22543d;
        }
        .error {
            background-color: #fef5e7;
            border: 1px solid #ed8936;
            color: #7b341e;
        }
        .info {
            background-color: #ebf8ff;
            border: 1px solid #63b3ed;
            color: #2c5282;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 1rem 0;
        }
        table th, table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        table th {
            background-color: #f7fafc;
            font-weight: 600;
        }
        .btn {
            display: inline-block;
            background-color: #667eea;
            color: white;
            padding: 0.75rem 1.5rem;
            text-decoration: none;
            border-radius: 6px;
            margin: 1rem 1rem 1rem 0;
            transition: background-color 0.3s ease;
        }
        .btn:hover {
            background-color: #5a67d8;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Resume Website - System Test</h1>
        
        <div class="info">
            <strong>Test performed at:</strong> <?php echo $currentTime; ?>
        </div>

        <h2>PHP Environment</h2>
        <table>
            <tr>
                <th>Property</th>
                <th>Value</th>
                <th>Status</th>
            </tr>
            <tr>
                <td>PHP Version</td>
                <td><?php echo $phpVersion; ?></td>
                <td><?php echo version_compare($phpVersion, '7.4.0', '>=') ? '✅ Good' : '⚠️ Update recommended'; ?></td>
            </tr>
            <tr>
                <td>Server Software</td>
                <td><?php echo htmlspecialchars($serverSoftware); ?></td>
                <td>✅ OK</td>
            </tr>
            <tr>
                <td>Document Root</td>
                <td><?php echo htmlspecialchars($documentRoot); ?></td>
                <td>✅ OK</td>
            </tr>
        </table>

        <h2>File System Tests</h2>
        
        <?php if ($configExists): ?>
            <div class="success">
                ✅ <strong>config.php found</strong> - Configuration file exists
            </div>
        <?php else: ?>
            <div class="error">
                ❌ <strong>config.php missing</strong> - Configuration file not found
            </div>
        <?php endif; ?>

        <?php if ($configReadable): ?>
            <div class="success">
                ✅ <strong>config.php readable</strong> - File permissions are correct
            </div>
        <?php else: ?>
            <div class="error">
                ❌ <strong>config.php not readable</strong> - Check file permissions
            </div>
        <?php endif; ?>

        <?php if ($configLoaded): ?>
            <div class="success">
                ✅ <strong>Configuration loaded</strong> - Resume data structure is valid
            </div>
        <?php else: ?>
            <div class="error">
                ❌ <strong>Configuration failed to load</strong> - Check PHP syntax in config.php
                <?php if (isset($configError)): ?>
                    <br><em>Error: <?php echo htmlspecialchars($configError); ?></em>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <h2>Required Files</h2>
        <table>
            <tr>
                <th>File</th>
                <th>Status</th>
                <th>Purpose</th>
            </tr>
            <?php
            $files = [
                'index.php' => 'Main resume page',
                'config.php' => 'Resume data configuration',
                'styles.css' => 'CSS styling',
                'script.js' => 'JavaScript functionality',
                'download.php' => 'PDF download handler',
                '.htaccess' => 'Server configuration'
            ];
            
            foreach ($files as $file => $purpose):
                $exists = file_exists($file);
            ?>
            <tr>
                <td><?php echo htmlspecialchars($file); ?></td>
                <td><?php echo $exists ? '✅ Found' : '❌ Missing'; ?></td>
                <td><?php echo htmlspecialchars($purpose); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <?php if ($configLoaded && isset($configData['personal_info'])): ?>
        <h2>Configuration Preview</h2>
        <div class="info">
            <strong>Name:</strong> <?php echo htmlspecialchars($configData['personal_info']['name'] ?? 'Not set'); ?><br>
            <strong>Title:</strong> <?php echo htmlspecialchars($configData['personal_info']['title'] ?? 'Not set'); ?><br>
            <strong>Email:</strong> <?php echo htmlspecialchars($configData['personal_info']['email'] ?? 'Not set'); ?>
        </div>
        <?php endif; ?>

        <h2>Next Steps</h2>
        <div class="info">
            <ol>
                <li>Review and update your information in <code>config.php</code></li>
                <li>Test the main resume page</li>
                <li>Customize the styling if needed</li>
                <li>Deploy to your web server</li>
            </ol>
        </div>

        <div style="margin-top: 2rem;">
            <a href="index.php" class="btn">View Resume Page</a>
            <a href="config.php" class="btn" target="_blank">Edit Configuration</a>
        </div>

        <h2>Troubleshooting</h2>
        <div class="info">
            <strong>Common Issues:</strong>
            <ul>
                <li><strong>500 Error:</strong> Check PHP syntax in config.php</li>
                <li><strong>Styling Issues:</strong> Ensure styles.css is properly linked</li>
                <li><strong>JavaScript Not Working:</strong> Check browser console for errors</li>
                <li><strong>Configuration Not Loading:</strong> Verify file permissions and PHP version</li>
            </ul>
        </div>
    </div>
</body>
</html>