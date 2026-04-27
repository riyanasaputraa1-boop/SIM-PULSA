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

    // Replace gradient background
    content = content.replace(/bg-gradient-to-br from-\[#39FF14\] to-\[#32CD32\]/g, 'bg-brand-neon');

    // Replace pink classes
    content = content.replace(/bg-pink-600/g, 'bg-[#535353]');
    content = content.replace(/bg-pink-700/g, 'bg-[#404040]');
    content = content.replace(/border-pink-600/g, 'border-[#535353]');
    content = content.replace(/border-pink-500/g, 'border-[#535353]');
    content = content.replace(/text-pink-600/g, 'text-[#535353]');
    content = content.replace(/text-pink-700/g, 'text-[#404040]');

    if (content !== originalContent) {
        fs.writeFileSync(file, content, 'utf8');
        console.log(`Updated: ${file}`);
    }
});
console.log('Pink replacement complete.');
