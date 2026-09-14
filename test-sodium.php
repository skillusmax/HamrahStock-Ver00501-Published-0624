<?php
if (extension_loaded('sodium')) {
    echo "✅ libsodium فعال است.  (extension_loaded('sodium')) ";
} else {
    echo "❌ libsodium فعال نیست.";
}
?>