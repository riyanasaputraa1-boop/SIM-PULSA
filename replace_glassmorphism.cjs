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

    // 1. Cards & Containers (Glassmorphism)
    // Replace the exact bg-white added previously
    content = content.replace(/bg-white shadow-md/g, 'bg-black/20 backdrop-blur-md shadow-lg');
    content = content.replace(/bg-white/g, 'bg-black/20');
    content = content.replace(/shadow-md/g, 'backdrop-blur-md shadow-lg');
    
    // 2. Form Inputs
    content = content.replace(/bg-gray-50/g, 'bg-black/30');
    content = content.replace(/border-gray-300/g, 'border-white/20');
    
    // 3. Borders
    content = content.replace(/border-gray-200/g, 'border-white/10');
    content = content.replace(/bg-gray-100/g, 'bg-white/10');

    // 4. Typography (Light theme text colors -> Dark theme text colors)
    content = content.replace(/text-gray-900/g, 'text-white');
    content = content.replace(/text-gray-700/g, 'text-white');
    content = content.replace(/text-gray-600/g, 'text-gray-200');
    content = content.replace(/text-gray-500/g, 'text-gray-300');
    content = content.replace(/text-gray-400/g, 'text-gray-400');
    
    // 5. Sidebar/Navbar specific fixes (pink-100 to white)
    content = content.replace(/text-pink-100/g, 'text-white');
    content = content.replace(/text-pink-200/g, 'text-gray-300');

    if (content !== originalContent) {
        fs.writeFileSync(file, content, 'utf8');
        console.log(`Updated: ${file}`);
    }
});
console.log('Glassmorphism replacement complete.');
