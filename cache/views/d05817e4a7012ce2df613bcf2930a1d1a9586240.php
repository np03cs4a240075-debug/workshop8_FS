<h2>Edit Student</h2>

<form method="post" action="?page=update&id=<?php echo e($student['id']); ?>">
Name: <input name="name" value="<?php echo e($student['name']); ?>"><br><br>
Email: <input name="email" value="<?php echo e($student['email']); ?>"><br><br>
Course: <input name="course" value="<?php echo e($student['course']); ?>"><br><br>
<button type="submit">Update</button>
</form>
<?php /**PATH C:\xampp\htdocs\workshop8_FS\app\views/students/edit.blade.php ENDPATH**/ ?>