const fs = require('fs');
let content = fs.readFileSync('resources/views/layouts/app.blade.php', 'utf8');

const navStart = content.indexOf('<nav');
const navEnd = content.indexOf('</nav>');

if (navStart !== -1 && navEnd !== -1) {
    let navContent = content.substring(navStart, navEnd);
    navContent = navContent.replace(/<svg class="w-4 h-4"/g, '<svg class="w-4 h-4 text-brand-magenta"');
    content = content.substring(0, navStart) + navContent + content.substring(navEnd);
    fs.writeFileSync('resources/views/layouts/app.blade.php', content, 'utf8');
    console.log('Fixed SVG classes in app.blade.php');
}
