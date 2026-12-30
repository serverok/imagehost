<?php

/*
| Security test for a running ImageHost site. Plain PHP, no framework needed.
|
|   php tests/security_test.php http://imagehost.test
|   php tests/security_test.php http://imagehost.test --admin=PASSWORD
|
| It uploads small test images. Without --admin they stay on the site and
| their ids are printed at the end. Never use --admin on a shared machine,
| other users can see the command line.
*/

if (PHP_SAPI !== 'cli') exit;

$base = rtrim(isset($argv[1]) ? $argv[1] : '', '/');
$admin = null;
foreach ($argv as $arg) if (strpos($arg, '--admin=') === 0) $admin = substr($arg, 8);
if (! $base) exit("Usage: php security_test.php URL [--admin=PASSWORD]\n");

$failed = 0; $passed = 0; $uploaded = array();

function check($name, $ok, $info = '') {
    global $failed, $passed;
    $ok ? $passed++ : $failed++;
    echo ($ok ? "PASS  " : "FAIL  ") . $name . ($ok || $info === '' ? '' : "  [$info]") . "\n";
}

class Browser {
    private $curl;
    public $token;
    function __construct() { $this->curl = curl_init(); curl_setopt($this->curl, CURLOPT_COOKIEFILE, ''); }
    function request($path, $post = null) {
        global $base;
        curl_setopt_array($this->curl, array(CURLOPT_URL => $base . $path, CURLOPT_RETURNTRANSFER => true, CURLOPT_HEADER => true,
            CURLOPT_TIMEOUT => 40, CURLOPT_HTTPGET => true, CURLOPT_USERAGENT => 'ImageHost-security-test'));
        if ($post !== null) curl_setopt_array($this->curl, array(CURLOPT_POST => true, CURLOPT_POSTFIELDS => $post));
        $out = curl_exec($this->curl);
        $size = curl_getinfo($this->curl, CURLINFO_HEADER_SIZE);
        $r = array('code' => curl_getinfo($this->curl, CURLINFO_HTTP_CODE), 'head' => substr($out, 0, $size), 'body' => (string) substr($out, $size),
            'to' => (string) curl_getinfo($this->curl, CURLINFO_REDIRECT_URL));
        if (preg_match('/name="csrf-token" content="([^"]+)"/', $r['body'], $m) || preg_match('/name="_token" type="hidden" value="([^"]+)"/', $r['body'], $m)) $this->token = $m[1];
        return $r;
    }
    function post($path, $data = array()) { return $this->request($path, array('_token' => $this->token) + $data); }
    function upload($file, $name, $mime = 'image/png') {
        $r = $this->post('/upload', array('image' => new CURLFile($file, $mime, $name), 'adult' => 1));
        $r['json'] = json_decode($r['body'], true);
        return $r;
    }
}

$dir = sys_get_temp_dir() . '/imagehost-test-' . getmypid(); mkdir($dir);
$gd = imagecreatetruecolor(120, 90); imagefill($gd, 0, 0, 0x3366cc);
imagepng($gd, "$dir/a.png"); imagejpeg($gd, "$dir/a.jpg"); imagegif($gd, "$dir/a.gif");
file_put_contents("$dir/poly.png", file_get_contents("$dir/a.png") . '<?php echo "RCE" . (6*7); ?>');
file_put_contents("$dir/head.gif", 'GIF89a' . pack('vv', 10, 10) . '<?php echo "RCE" . (6*7); ?>');
file_put_contents("$dir/text.png", '<?php echo 1;');

echo "== Pages\n";
$b = new Browser;
foreach (array('/', '/gallery', '/login', '/signup', '/forgot-password', '/p/contact', '/admin') as $p) {
    $r = $b->request($p); check("page $p opens", $r['code'] == 200, $r['code']);
}
$r = $b->request('/');
check('security headers', stripos($r['head'], 'X-Content-Type-Options: nosniff') && stripos($r['head'], 'X-Frame-Options'));
check('session cookie is HttpOnly', (bool) preg_match('/laravel_session=.*httponly/i', $r['head']));
if (strpos($base, 'https') === 0) check('session cookie is Secure', (bool) preg_match('/laravel_session=.*secure/i', $r['head']));

echo "== Hidden files\n";
foreach (array('/storage/logs/laravel.log', '/storage/meta/database.php', '/storage/meta/app_key.php', '/app/config/database.php', '/config/app.php', '/routes/web.php', '/.env', '/vendor/composer/installed.json', '/composer.json',
    '/sql/1.php', '/README/INSTALL.TXT', '/.git/config', '/.htaccess', '/backup.sql.gz', '/artisan') as $p) {
    $r = $b->request($p); check("$p is blocked", in_array($r['code'], array(403, 404)), $r['code']);
}

echo "== Installer and upgrade\n";
foreach (array('/install', '/install/database-info', '/install/import', '/install/check-permission') as $p) {
    $r = $b->request($p); check("$p is closed", $r['code'] == 404, $r['code']);
}
$r = $b->post('/install/import'); check('POST /install/import is closed', $r['code'] == 404, $r['code']);
$r = $b->post('/install/database-info', array('database_name' => 'x', 'database_username' => 'x', 'database_password' => 'x')); check('POST /install/database-info is closed', $r['code'] == 404, $r['code']);
$r = $b->request('/install/success'); check('/install/success shows no password', $r['code'] == 302, $r['code']);
$r = $b->request('/upgrade'); check('/upgrade needs admin', $r['code'] == 302 && substr($r['to'], -6) == '/admin', $r['code'] . $r['to']);
$r = $b->post('/upgrade'); check('POST /upgrade needs admin', $r['code'] == 302 && substr($r['to'], -6) == '/admin', $r['code'] . $r['to']);

echo "== Upload\n";
$b->request('/');
$r = $b->request('/upload', array('image' => new CURLFile("$dir/a.png", 'image/png', 'a.png'))); check('upload without token is refused', $r['code'] == 403, $r['code']);
foreach (array('a.png' => 'png', 'a.jpg' => 'jpg', 'a.gif' => 'gif') as $f => $ext) {
    $r = $b->upload("$dir/$f", $f); $ok = isset($r['json']['return']) && $r['json']['return'] == 'success';
    check("normal $ext upload works", $ok, substr($r['body'], 0, 150)); if ($ok) $uploaded[] = $r['json']['imageUid'];
}
foreach (array('shell.php', 'shell.phtml', 'shell.PHP', 'shell.php.png', 'x.phar', '.htaccess', '../../evil.php') as $name) {
    $r = $b->upload("$dir/poly.png", $name); $id = isset($r['json']['imageUid']) ? $r['json']['imageUid'] : 0;
    if (! $id) { check("$name is refused", $r['code'] == 200 && $r['json']['return'] == 'error', $r['code']); continue; }
    $uploaded[] = $id; $folder = substr(md5(floor($id / 1000) + 1), 1, 10);
    $img = $b->request("/uploads/$folder/$id.png"); $raw = $b->request("/uploads/$folder/$id." . pathinfo($name, PATHINFO_EXTENSION));
    check("$name is stored as .png and never runs", $img['code'] == 200 && strpos($img['body'], 'RCE42') === false && (substr($name, -4) == '.png' || ($raw['code'] != 200 && strpos($raw['body'], 'RCE42') === false)), $img['code'] . '/' . $raw['code']);
}
foreach (array('head.gif', 'text.png') as $f) { $r = $b->upload("$dir/$f", 'x.php'); check("fake image $f is refused", $r['code'] == 200 && $r['json']['return'] == 'error', $r['code'] . substr($r['body'], 0, 100)); }

$xss = '"><img src=x onerror=alert(1)>.png';
$r = $b->upload("$dir/a.png", 'b' . $xss); $id = isset($r['json']['imageUid']) ? $r['json']['imageUid'] : 0; $uploaded[] = $id;
foreach (array("/v/$id", "/upload/success?id=$id", "/image-nextprev/$id") as $p) { $r = $b->request($p); check("file name is escaped on " . strtok($p, '?'), $r['code'] == 200 && strpos($r['body'], '<img src=x') === false, $r['code']); }

$r = $b->request('/js/ekko-lightbox.min.js'); check('image popup shows the file name as text', strpos($r['body'], 'title").html(') === false && strpos($r['body'], '(this.options.title||"&nbsp;")') === false);
$r = $b->request("/v/$id"); check('image page has its own title and no AddThis', preg_match('/<title>b[^<]+ - /', $r['body']) && stripos($r['body'], 'addthis') === false);
foreach (array('/sitemap.xml', '/sitemap-0.xml') as $p) { $r = $b->request($p); check("$p is valid XML", $r['code'] == 200 && @simplexml_load_string($r['body']) !== false, $r['code']); }

echo "== Upload by URL\n";
foreach (array('http://127.0.0.1/a.png', 'http://localhost/a.png', 'http://169.254.169.254/latest/meta-data/a.png', 'http://10.0.0.1/a.png', 'http://[::1]/a.png', 'http://2130706433/a.png', 'http://0x7f.1/a.png',
    'http://127.0.0.1.nip.io/a.png', 'http://example.com:22/a.png', 'http://example.com@127.0.0.1/a.png', 'file:///etc/passwd.png', 'ftp://example.com/a.png', 'http://example.com/a.png') as $url) {
    $b->request('/'); $r = $b->post('/upload/link', array('url' => $url)); check("refused: $url", $r['code'] == 302 && strpos($r['to'], 'success') === false, $r['code'] . $r['to']);
}

echo "== Actions need POST and token\n";
$b->request('/'); $id = $uploaded[0];
foreach (array("/image-delete/$id", "/user/set-image-type/$id", "/image-report/$id/1", "/image-like/$id/like", "/admin/image/delete/$id", "/admin/user/delete/1", "/admin/page/delete/1") as $p) {
    $r = $b->request($p); check("GET $p does nothing", in_array($r['code'], array(302, 404, 405)), $r['code']);
    $r = $b->request($p, array('x' => 1)); check("POST $p without token is refused", in_array($r['code'], array(302, 403)), $r['code']);
}
$r = $b->post("/admin/image/delete/$id"); check('admin delete needs admin login', $r['code'] == 302 && substr($r['to'], -6) == '/admin', $r['code'] . $r['to']);
$r = $b->request("/v/$id"); check('image still exists', $r['code'] == 200, $r['code']);

echo "== Accounts\n";
$v = new Browser; $r = $v->request('/upload/pre-success?id=1'); $r = $v->request('/user/account'); check('pre-success does not log in as image owner', $r['code'] == 302, $r['code']);
$v->request('/login'); $r = $v->post('/login', array('email' => 'nobody@example.com', 'password' => 'x')); $r = $v->request('/login');
check('login does not reveal if an email exists', strpos($r['body'], 'Email address not found') === false && strpos($r['body'], 'Invalid E-Mail') !== false);
$r = $v->request('/logout'); check('logout as guest works', $r['code'] == 302, $r['code']);
$r = $v->request('/reset-password/x'); check('bad reset link is refused', $r['code'] == 302, $r['code']);

if ($admin !== null) {
    echo "== Admin\n";
    $a = new Browser; $a->request('/admin'); $r = $a->post('/admin', array('username' => 'admin', 'password' => 'buyscripts')); check('default password does not work', substr($r['to'], -11) != '/admin/home', $r['to']);
    $a->request('/admin'); $r = $a->post('/admin', array('username' => 'admin', 'password' => $admin)); check('admin login works', substr($r['to'], -11) == '/admin/home', $r['to']);
    foreach (array('home', 'images', 'images?status=pending', 'users', 'pages', 'settings', 'mail-settings', 'ads', 'servers', 'spam-reports', 'search-images?name=onerror', 'image/' . end($uploaded), 'image/edit/' . end($uploaded)) as $p) {
        $r = $a->request("/admin/$p"); check("admin/$p opens, output escaped", $r['code'] == 200 && strpos($r['body'], '<img src=x') === false, $r['code'] . $r['to']);
    }
    $r = $a->request('/admin/images?status=' . urlencode('"><img src=x>')); check('admin status is escaped', $r['code'] == 200 && strpos($r['body'], '<img src=x') === false, $r['code']);
    foreach (array_filter($uploaded) as $id) $a->post("/admin/image/delete/$id");
    $r = $a->request('/v/' . $uploaded[0]); check('admin can delete images', $r['code'] == 302, $r['code']); $uploaded = array();
}

array_map('unlink', glob("$dir/*")); rmdir($dir);
echo "\n$passed passed, $failed failed\n";
if ($uploaded) echo "Test images left on the site: " . implode(',', array_filter($uploaded)) . "\n";
exit($failed ? 1 : 0);
