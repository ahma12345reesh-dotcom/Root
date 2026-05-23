function registerCourse(id){

fetch("php/register_course.php?id=" + id)
.then(response => response.text())
.then(data => {
    alert(data);
});

}
