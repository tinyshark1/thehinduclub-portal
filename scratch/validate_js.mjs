import fs from 'fs';
import vm from 'vm';

function checkJsInPhp(filePath) {
  const content = fs.readFileSync(filePath, 'utf8');
  // Strip PHP tags into strings or safe values
  const noPhp = content.replace(/<\?php[\s\S]*?\?>/g, '""');
  const scriptRegex = /<script\b([^>]*)>([\s\S]*?)<\/script>/gi;
  let match;
  let idx = 1;
  let hasErrors = false;
  console.log(`Checking ${filePath}...`);
  while ((match = scriptRegex.exec(noPhp)) !== null) {
    const attrs = match[1];
    if (attrs.includes('application/ld+json')) continue;
    const js = match[2];
    if (js.trim().length === 0) continue;
    try {
      new vm.Script(js);
      console.log(`  Block #${idx++}: Valid JS syntax (${js.trim().length} chars)`);
    } catch(err) {
      console.error(`  Block #${idx++}: ❌ SYNTAX ERROR:\n`, err.stack);
      hasErrors = true;
    }
  }
  if (hasErrors) process.exit(1);
}

checkJsInPhp('theme/thehinduclub/header.php');
checkJsInPhp('theme/thehinduclub/index.php');
checkJsInPhp('theme/thehinduclub/footer.php');
checkJsInPhp('theme/thehinduclub/page-daily-editorial.php');
checkJsInPhp('theme/thehinduclub/page-current-affairs.php');
checkJsInPhp('theme/thehinduclub/page-quiz.php');
console.log('✅ ALL TEMPLATES PASS JAVASCRIPT SYNTAX VALIDATION!');
