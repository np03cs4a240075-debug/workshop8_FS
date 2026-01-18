@<h2>Student List</h2>

<a href="?page=create">➕ Add Student</a>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Action</th>
</tr>

<?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
    <td><?php echo e($s['id']); ?></td>
    <td><?php echo e($s['name']); ?></td>
    <td><?php echo e($s['email']); ?></td>
    <td><?php echo e($s['course']); ?></td>
    <td>
        <a href="?page=edit&id=<?php echo e($s['id']); ?>">Edit</a> |
        <a href="?page=delete&id=<?php echo e($s['id']); ?>"
           onclick="return confirm('Delete?')">Delete</a>
    </td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>
<?php /**PATH C:\xampp\htdocs\workshop8_FS\app\views/students/index.blade.php ENDPATH**/ ?>