<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('admin');

$message = '';
$messageType = '';

// Handle user deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $userId = (int)$_POST['user_id'];
    
    try {
        $conn = getConnection();
        
        // Don't allow deleting admin users
        $stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && $user['role'] !== 'admin') {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            
            $message = 'User deleted successfully.';
            $messageType = 'success';
        } else {
            $message = 'Cannot delete admin users.';
            $messageType = 'error';
        }
    } catch (Exception $e) {
        $message = 'Error deleting user.';
        $messageType = 'error';
    }
}

// Get all users
try {
    $conn = getConnection();
    $stmt = $conn->prepare("
        SELECT u.*, 
               CASE 
                   WHEN u.role = 'graduate' THEN (SELECT COUNT(*) FROM applications WHERE graduate_id = u.id)
                   WHEN u.role = 'employer' THEN (SELECT COUNT(*) FROM jobs WHERE employer_id = u.id)
                   ELSE 0
               END as activity_count
        FROM users u 
        WHERE u.role != 'admin'
        ORDER BY u.created_at DESC
    ");
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $users = [];
}

$pageTitle = 'Manage Users - Admin';
$cssPath = '../css/style.css';
$jsPath = '../js/script.js';
?>

<?php include '../includes/header.php'; ?>

<div class="card">
    <h1>Manage Users</h1>
    <p style="color: #7f8c8d; margin-bottom: 30px;">
        View and manage all registered users in the system.
    </p>
    
    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>
</div>

<?php if ($users): ?>
    <div class="card">
        <h2>All Users (<?php echo count($users); ?>)</h2>
        
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Company/Skills</th>
                        <th>Activity</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($user['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td style="text-transform: capitalize;">
                                <span style="background-color: <?php echo $user['role'] === 'employer' ? '#3498db' : '#27ae60'; ?>; color: white; padding: 3px 8px; border-radius: 3px; font-size: 12px;">
                                    <?php echo $user['role']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($user['role'] === 'employer' && !empty($user['company_name'])): ?>
                                    <span style="color: #2c3e50;">🏢 <?php echo htmlspecialchars($user['company_name']); ?></span>
                                <?php elseif ($user['role'] === 'graduate' && !empty($user['skills'])): ?>
                                    <span style="color: #555; font-size: 14px;">
                          r.php'; ?>s/footede./incluinclude '.
<?php dif; ?>
<?php eniv>
</d
      </div>
       yet.</p>egistereds have rp>No user     <      d</h3>
 Users Foun <h3>No          
  d;">lor: #7f8c8: 40px; congddinter; paalign: cee="text-  <div styl    card">
  v class="<di?>
    lse: hp e
    
<?p  </div>iv>
       </d
   v> </di       iv>
    ers</d>Active Usabel"stat-ldiv class="     <         >
        </div       ?>
              ;
         iveUsers)$actount(o cch   e                    });
         
        nt'] > 0;ivity_couurn $u['act       ret                on($u) {
  functiter($users,ray_filers = ar   $activeUs             
        <?php                 ">
numbertat-ss="s  <div cla       
       tat-card">s="siv clas   <d
                   /div>
    <
           Month</div>hisbel">New Tt-la"stalass=     <div c           /div>
   <          ?>
                
       $newUsers); count( echo                 
        });     
         th;= $thisMon_at'])) ==['createdstrtotime($u-m',  date('Y     return                   h) {
$thisMontuse (unction($u) rs, fuseter($ array_filewUsers =   $n                 ('Y-m');
nth = dateMo $this           
             <?php          
      r">t-numbe"sta<div class=      
          ">t-cardtass="s  <div cla
                      </div>
  
          /div>oyers<">Empltat-labelv class="s <di                </div>
                ?>
                  ;
 ers)unt($employo co     ech     
          er'; });employle'] === 'eturn $u['ro$u) { r, function(ilter($usersarray_femployers =     $           p 
        <?ph              >
   -number"="stativ class<d         ">
       t-cardstaclass="iv      <d   
           /div>
             <
    </div>">Graduates"stat-labels=las c <div     
          /div>          <>
             ?            es);
 raduat$gount(     echo c               uate'; });
ad] === 'grn $u['role'{ returunction($u)  fr($users,filtey_tes = arraradua   $g                 <?php 
              ">
      at-numberss="st    <div cla            ard">
at-cass="stdiv cl         <>
   er"s-containss="stat cla  <div/h2>
      tistics<r Sta    <h2>Use    ">
ass="card<div cl-->
    Statistics <!-- User 
    v>
    
    </di </div>
         </table>          dy>
  </tbo           >
   ndforeach; ?p e<?ph                    
/tr>    <                 d>
            </t               orm>
       </f                           on>
       </butt                           ete
       🗑️ Del                               ">
      r btn-smalldangetn btn-"bclass=r" elete_use"dmit" name= type="subon       <butt                  
           ; ?>">']o $user['idhp echvalue="<?p" idame="user_" n="hiddenpetyut     <inp                            
    .')">donebe unon cannot actiser? This lete this udewant to ou  you sure yirm('Areurn confsubmit="ret         on                             " 
inline;"display: e=on="" stylPOST" actimethod="rm <fo                               <td>
                         /td>
    t']); ?><created_aate($user['formatDphp echo ><?   <td                    
        </td>                      dif; ?>
   hp en         <?p               
        stedjobs po> unt']; ?_co'activityuser[ echo $     <?php                           ?>
    er'): loy === 'emp['role']eif ($user els    <?php                       ns
     catio> appliy_count']; ?vitacti['ercho $us    <?php e                             : ?>
   ate')'gradu] === ser['role' if ($u   <?php                      
       d>     <t                     
    </td>                  
        p endif; ?>  <?ph                   
           </span>cified;">Not spele: italic-sty8d; font #7f8c"color: style=    <span                               : ?>
  <?php else                             </span>
                             
         '); ?> '.' : ? '..) > 30['skills']($usertrlen(s . 0, 30))s'], ['skillserbstr($usuars(lchmlspeciao ht<?php ech              