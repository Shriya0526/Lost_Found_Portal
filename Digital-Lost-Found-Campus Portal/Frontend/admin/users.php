<?php
$pageTitle = "User Management";
include "partials/header.php";
?>

<div class="page-head">
    <div>
        <h2>User Management</h2>
        <p>Manage system users and roles</p>
    </div>
</div>

<div class="table-card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>NAME</th>
                    <th>EMAIL</th>
                    <th>ROLE</th>
                    <th>STATUS</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>John Doe</td>
                    <td>john.doe@gctu.edu.gh</td>
                    <td>Student</td>
                    <td><span class="badge approved">Active</span></td>
                    <td><div class="actions"><span class="icon-btn view">👁</span><span class="icon-btn edit">✎</span></div></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include "partials/footer.php"; ?>