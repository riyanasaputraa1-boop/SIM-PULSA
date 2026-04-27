const fs = require('fs');
let content = fs.readFileSync('resources/views/layouts/app.blade.php', 'utf8');

// Replace bg-[#535353] with bg-[#535353] text-brand-magenta in icon wrappers
content = content.replace(/'bg-\\[#535353\\]'/g, "'bg-[#535353] text-brand-magenta'");
content = content.replace(/bg-\\[#535353\\] flex/g, "bg-[#535353] text-brand-magenta flex");

fs.writeFileSync('resources/views/layouts/app.blade.php', content, 'utf8');
console.log('Sidebar icons updated in app.blade.php');
