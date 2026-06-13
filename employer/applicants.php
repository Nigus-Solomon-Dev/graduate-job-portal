<?php
require_once '../config/database.php';
require_once '../includes/functions.php';

requireRole('employer');

$jobId = isset($_GET['job_id']) ? (int)$_GET['job_id'] : 0;

// Get employer's jobs for dropdown
try {
    $conn = getConnection();
    $stmt = $conn->prepare("SELECT id, title FROM jobs WHERE employer_id = ? ORDER BY created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $employerJobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $employerJobs = [];
}

// Get applicants for selected job or all jobs
try {
    if ($jobId > 0) {
        // Verify job belongs to this employer
        $stmt = $conn->prepare("SELECT id, title FROM jobs WHERE id = ? AND employer_id = ?");
        $stmt->execute([$jobId, $_SESSION['user_id']]);
        $selectedJob = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($selectedJob) {
            // Get applicants for specific job
            $stmt = $conn->prepare("
                SELECT a.*, j.title as job_title, u.name, u.email, u.skills
                FROM applications a
                JOIN jobs j ON a.job_id = j.id
                JOIN users u ON a.graduate_id = u.id
                WHERE j.id = ? AND j.employer_id = ?
                ORDER BY a.applied_at DESC
            ");
            $stmt->execute([$jobId, $_SESSION['user_id']]);
        } else {
            $selectedJob = null;
            $stmt = null;
        }
    } else {
        // Get all applicants for all employer's jobs
        $stmt = $conn->prepare("
            SELECT a.*, j.title as job_title, u.name, u.email, u.skills
            FROM applications a
            JOIN jobs j ON a.job_id = j.id
            JOIN users u ON a.graduate_id = u.id
            WHERE j.employer_id = ?
            ORDER BY a.applied_at DESC
        ");
        $stmt->execute([$_SESSION['user_id']]);
        $selectedJob = null;
    }
    
    $applicants = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
} catch (Exception $e) {
    $applicants = [];
    $selectedJob = null;
}

$pageTitle = 'View Applicants - Employer';
$cssPath = '../css/style.css';
$jsPath = '../js/script.js';
?>

<?php include '../includes/header.php'; ?>

<div class="card">
    <h1>Job Applicants</h1>
    <p style="color: #7f8c8d; margin-bottom: 30px;">
        Review applications and download CVs from interested candidates.
    </p>
    
    <!-- Job Filter -->
    <div style="margin-bottom: 30px;">
        <label for="jobFilter" style="display: block; margin-bottom: 10px; font-weight: bold;">Filter by Job:</label>
        <select id="jobFilter" onchange="filterByJob()" style="padding: 10px; border: 1px solid #ddd; border-radius: 4px; width: 300px;">
            <option value="0">All Jobs</option>
            <?php foreach ($employerJobs as $job): ?>
                <option value="<?php echo $job['id']; ?>" <?php echo $jobId == $job['id'] ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($job['title']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    
    <?php if ($selectedJob): ?>
        <div style="background-color: #e8f5e8; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
            <h3 style="color: #27ae60; margin-bottom: 5px;">Showing applicants for:</h3>
            <p style="font-size: 18px; font-weight: bold;"><?php echo htmlspecialchars($selectedJob['title']); ?></p>
        </div>
    <?php endif; ?>
</div>

<?php if ($applicants): ?>
    <div class="card">
        <h2>Applications Received (<?php echo count($applicants); ?>)</h2>
        
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Candidate Name</th>
                        <th>Email</th>
                        <th>Job Applied For</th>
                        <th>Skills</th>
                        <th>Applied Date</th>
                        <th>CV</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($applicants as $applicant): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($applicant['name']); ?></strong>
                            </td>
                            <td>
                                <a href="mailto:<?php echo htmlspecialchars($applicant['email']); ?>" 
                                   style="color: #3498db;">
                                    <?php echo htmlspecialchars($applicant['email']); ?>
                                </a>
                            </td>
                            <td><?php echo htmlspecialchars($applicant['job_title']); ?></td>
                            <td>
                                <?php if (!empty($applicant['skills'])): ?>
                                    <span style="font-size: 14px; color: #555;">
                                        <?php echo htmlspecialchars(substr($applicant['skills'], 0, 50)) . (strlen($applicant['skills']) > 50 ? '...' : ''); ?>
                                    </span>
                                <?php else: ?>
                                    <span style="color: #7f8c8d; fo ?>r.php';otes/foudecl/ine '..includ
<?php pt>
cri }
}
</sobId;
    + job_id='cants.php?jf = 'appliocation.hre.ldow   win  
   se {;
    } elicants.php'= 'applhref location.    window.
     '0') {Id ===   if (joblue;
 .vailter')ntById('jobF.getEleme= documentconst jobId {
    Job() lterByunction fi>
f<script ?>

php endif;  </div>
<?iv>
         </d  </div>
          a>
 ew Job</ N">Post atn class="b"php-job.ef="posta hr   <            ">
 x;p: 20pin-toarge="mdiv styl       < ?>
     endif;    <?php >
        </ps yet.plicationd any apceive't rehavenp>You     <           
 lse: ?> <?php e
            yet.</p>; ?>"b['title'])edJocthars($seleecialchtmlspp echo for "<?ph applied o one has   <p>N              ?>
):tedJob($selec?php if   <          >
t</h3Yeplications h3>No Ap       <;">
     #7f8c8d; color: ing: 40pxnter; paddign: cet-ale="texylst   <div ">
     "carddiv class=    <>
se: ? el?phpiv>
    
<>
    </d       </divv>
    </di    
     /div>V<h C">Witlabelstat-="div class  <              </div>
           ?>
                       
  );$withCV count(     echo                 });
               ']);
   pp['cv_pathty($aurn !emp       ret              $app) {
   function(cants, plir($ap_filtearray  $withCV =                 
       <?php            
    >umber"t-nclass="sta <div          ">
      rdat-castv class="       <di
             >
    div        </iv>
    /dandidates<">Unique Cstat-label"ss=<div cla                /div>
  <         ?>
                         didates);
eCancount($uniquho ec          
          ate_id'));, 'graduplicantsapcolumn($ique(array_array_unates = queCandidni          $u          
?php    <               er">
  "stat-numbs=  <div clas           ">
   "stat-cardlass= <div c           
       >
            </div
     v>ons</diplicatiAp">Total elabss="stat-l claiv   <d        >
      ?></divplicants);ount($ap echo cber"><?phpnumstat-s=" clas  <div           ">
   ardss="stat-c  <div cla          
iner">stats-contalass="iv c      <d/h2>
  istics<ion Stat>Applicath2>
        <s="card"as<div cl
    -->tatistics  Summary S   <!--
    
 iv>   </d
       </div>>
   </table
           body> </t           ; ?>
    reachndfo e?php       <         >
      </tr                    td>
         </                  ; ?>
   endif?php        <                     
    /span>">No CV< #7f8c8d;olor:n style="c  <spa                              ?>
     php else:     <?                       </a>
                                      CV
    📄 Download                                       
60;">7ae: #2colorckground-"ba" style= btn-smalltnss="blank" cla="_bet  targ                                    ); ?>" 
 path']plicant['cv_($appecialcharscho htmls"../<?php eef=       <a hr                           ?>
  '])): _pathnt['cvplicaempty($aphp if (!         <?p                    
    <td>                           /td>
; ?><])'applied_at'pplicant[($ateho formatDad><?php ec  <t                         </td>
                             dif; ?>
   <?php en                           pan>
  ied</sifot specitalic;">Nnt-style: 