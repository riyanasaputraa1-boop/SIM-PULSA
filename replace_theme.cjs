const fs = require('fs');
const path = require('path');

const viewsDir = path.join(__dirname, 'resources', 'views');

function walk(dir) {
    let results = [];
    const list = fs.readdirSync(dir);
    list.forEach(file => {
        file = path.join(dir, file);
        const stat = fs.statSync(file);
        if (stat && stat.isDirectory()) {
            results = results.concat(walk(file));
        } else if (file.endsWith('.blade.php')) {
            results.push(file);
        }
    });
    return results;
}

const files = walk(viewsDir);

files.forEach(file => {
    let content = fs.readFileSync(file, 'utf8');
    let originalContent = content;

    // 1. Global Background
    content = content.replace(/bg-brand-blue-500/g, 'bg-gradient-to-br from-[#39FF14] to-[#32CD32]');

    // 2. Sidebar / Topbar / Navbar
    content = content.replace(/bg-brand-blue-900/g, 'bg-brand-magenta');
    content = content.replace(/bg-brand-blue-800\/80/g, 'bg-white/90 text-gray-900 shadow-sm');
    content = content.replace(/bg-brand-blue-800\/60/g, 'bg-pink-600');
    content = content.replace(/bg-brand-blue-800\/50/g, 'bg-pink-700');
    content = content.replace(/bg-brand-blue-700\/50/g, 'bg-gray-100');
    content = content.replace(/bg-brand-blue-700\/40/g, 'border-gray-200');
    content = content.replace(/bg-brand-blue-700\/30/g, 'bg-gray-50');

    // 3. Cards & Containers
    content = content.replace(/bg-brand-blue-800\/40/g, 'bg-white');
    content = content.replace(/backdrop-blur-sm/g, 'shadow-md');
    // For inputs
    content = content.replace(/bg-brand-blue-900\/50/g, 'bg-gray-50');
    content = content.replace(/border-brand-blue-700\/50/g, 'border-gray-300');
    
    // 4. Buttons & Badges (Brand Mint -> Brand Magenta)
    content = content.replace(/bg-brand-mint-500/g, 'bg-brand-magenta');
    content = content.replace(/hover:bg-brand-mint-400/g, 'hover:bg-pink-600');
    content = content.replace(/text-brand-mint-400/g, 'text-brand-magenta');
    content = content.replace(/text-brand-mint-500/g, 'text-brand-magenta');
    content = content.replace(/border-brand-mint-500/g, 'border-brand-magenta');
    content = content.replace(/ring-brand-mint-500/g, 'ring-brand-magenta');
    content = content.replace(/shadow-brand-mint-500/g, 'shadow-brand-magenta');
    content = content.replace(/text-brand-blue-900/g, 'text-white'); // Text inside previous mint buttons

    // 5. Typography (General Text)
    // Dark theme text colors -> Light theme text colors
    content = content.replace(/text-blue-200/g, 'text-gray-600');
    content = content.replace(/text-blue-300/g, 'text-gray-700');
    content = content.replace(/text-blue-400/g, 'text-gray-500');
    content = content.replace(/text-blue-500/g, 'text-gray-400');
    
    // Changing text-white to text-gray-900 inside cards, but we need to be careful not to break text in buttons/sidebar
    // Let's manually handle text-white where it's obvious like in headings inside cards
    content = content.replace(/class="([^"]*)text-white([^"]*)"/g, (match, p1, p2) => {
        // If it's a sidebar text, button, or badge, keep it white. 
        // We will do a generic replace and then manually fix layouts/app.blade.php which has the sidebar
        if (p1.includes('bg-brand-magenta') || p1.includes('bg-pink') || p2.includes('bg-brand-magenta') || p2.includes('bg-pink')) {
            return match; // Keep white if background is magenta/pink
        }
        return `class="${p1}text-gray-900${p2}"`;
    });

    if (content !== originalContent) {
        fs.writeFileSync(file, content, 'utf8');
        console.log(`Updated: ${file}`);
    }
});
console.log('Theme replacement complete.');
