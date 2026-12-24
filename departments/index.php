<?php
require_once "../admin/auth.php";
require_once "../config/database.php";
require_once "../includes/header.php";

$sql = "SELECT dept_id, dept_name
        FROM DEPARTMENT
        ORDER BY dept_id";

$stmt = $pdo->query($sql);

$departments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="max-w-7xl mx-auto">

    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between
                gap-4 mb-8">

        <div>
            <h1 class="text-3xl font-bold text-blue-700">
                Hospital Departments
            </h1>

            <p class="text-gray-500 mt-2">
                Explore and manage hospital departments.
            </p>
        </div>

        <!-- Add Department -->
        <a href="add.php"
           class="inline-block bg-blue-600 text-white px-5 py-3
                  rounded-lg font-semibold hover:bg-blue-700 transition">
            + Add Department
        </a>

    </div>


    <!-- MAIN DEPARTMENT CARD -->
    <div class="bg-white/90 backdrop-blur-sm
                rounded-3xl shadow-2xl
                border border-white/60
                p-6 md:p-10">

        <div class="grid grid-cols-1 lg:grid-cols-2
                    gap-8 items-stretch">


            <!-- LEFT DEPARTMENT NAVIGATION CARD -->
            <!-- LEFT DEPARTMENT NAVIGATION CARD -->
<div class="bg-blue-300/30
            backdrop-blur-md
            border border-white/70
            rounded-3xl
            text-gray-800
            min-h-[520px]
            flex flex-col
            items-center
            justify-between
            py-8 px-6
            shadow-xl">


                <!-- UP BUTTON -->
                <button
                    type="button"
                    onclick="previousDepartment()"
                    class="w-14 h-14
                           rounded-full
                           bg-white
                           text-blue-700
                           flex items-center justify-center
                           text-2xl
                           font-bold
                           shadow-lg
                           border-4 border-white/40
                           hover:bg-cyan-50
                           hover:scale-110
                           active:scale-95
                           transition duration-200"
                    aria-label="Previous Department">

                    ▲

                </button>


                <!-- DEPARTMENT INFORMATION -->
                <div class="text-center px-4">

                    <p class="text-xs uppercase
                              tracking-[0.3em]
                              text-white/80
                              mb-5">

                        Hospital Department

                    </p>


                    <h2 id="departmentName"
                        class="text-3xl md:text-4xl
                               font-bold
                               leading-tight
                               drop-shadow-md">

                        <?php
                        if (!empty($departments)) {
                            echo htmlspecialchars(
                                $departments[0]['dept_name']
                            );
                        } else {
                            echo "No Departments";
                        }
                        ?>

                    </h2>


                    <div class="w-16 h-1
                                bg-white/70
                                rounded-full
                                mx-auto
                                my-5">
                    </div>


                    <p id="departmentId"
                       class="text-sm
                              text-white/80">

                        <?php
                        if (!empty($departments)) {
                            echo "Department ID: " .
                                 htmlspecialchars(
                                     $departments[0]['dept_id']
                                 );
                        }
                        ?>

                    </p>

                </div>


                <!-- DOWN BUTTON -->
                <button
                    type="button"
                    onclick="nextDepartment()"
                    class="w-14 h-14
                           rounded-full
                           bg-white
                           text-blue-700
                           flex items-center justify-center
                           text-2xl
                           font-bold
                           shadow-lg
                           border-4 border-white/40
                           hover:bg-cyan-50
                           hover:scale-110
                           active:scale-95
                           transition duration-200"
                    aria-label="Next Department">

                    ▼

                </button>

            </div>


            <!-- RIGHT DEPARTMENT IMAGE CARD -->
            <div class="relative
                        min-h-[520px]
                        rounded-3xl
                        overflow-hidden
                        shadow-xl
                        bg-gray-100">

                <img
                    id="departmentImage"
                    src=""
                    alt="Department"
                    class="absolute inset-0
                           w-full h-full
                           object-cover
                           transition-opacity duration-500">


                <!-- IMAGE OVERLAY -->
                <div class="absolute inset-0
                            bg-gradient-to-t
                            from-black/70
                            via-black/10
                            to-transparent">
                </div>


                <!-- IMAGE TEXT -->
                <div class="absolute
                            bottom-0
                            left-0
                            right-0
                            p-6 md:p-8
                            text-white">

                    <p class="text-xs uppercase
                              tracking-[0.25em]
                              text-white/80">

                        Hospital Department

                    </p>

                    <h3 id="imageDepartmentName"
                        class="text-3xl md:text-4xl
                               font-bold mt-2
                               drop-shadow-lg">

                        <?php
                        if (!empty($departments)) {
                            echo htmlspecialchars(
                                $departments[0]['dept_name']
                            );
                        }
                        ?>

                    </h3>

                </div>

            </div>

        </div>


        <!-- DEPARTMENT MANAGEMENT -->
        <div class="mt-10 pt-8
                    border-t border-gray-200">

            <h2 class="text-xl font-bold text-gray-800 mb-5">
                Manage Departments
            </h2>


            <div class="grid grid-cols-1 md:grid-cols-2
                        lg:grid-cols-3 gap-5">

                <?php foreach ($departments as $row) { ?>

                    <div class="bg-gray-50
                                p-5
                                rounded-xl
                                border border-gray-200
                                hover:shadow-md
                                transition">

                        <h3 class="text-lg font-semibold text-blue-700">

                            <?php
                            echo htmlspecialchars(
                                $row['dept_name']
                            );
                            ?>

                        </h3>


                        <p class="text-gray-600 text-sm
                                  mt-1 mb-4">

                            Department ID:

                            <span class="font-semibold">

                                <?php
                                echo htmlspecialchars(
                                    $row['dept_id']
                                );
                                ?>

                            </span>

                        </p>


                        <div class="flex gap-3">

                            <a href="edit.php?id=<?php echo $row['dept_id']; ?>"
                               class="flex-1 text-center
                                      bg-yellow-500
                                      text-white
                                      px-3 py-2
                                      rounded-lg
                                      hover:bg-yellow-600
                                      transition
                                      font-semibold">

                                Edit

                            </a>


                            <a href="delete.php?id=<?php echo $row['dept_id']; ?>"
                               onclick="return confirm('Are you sure you want to delete this department?');"
                               class="flex-1 text-center
                                      bg-red-600
                                      text-white
                                      px-3 py-2
                                      rounded-lg
                                      hover:bg-red-700
                                      transition
                                      font-semibold">

                                Delete

                            </a>

                        </div>

                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

</div>


<script>

const departments = <?php echo json_encode($departments); ?>;

let currentDepartment = 0;


/* Department ID → Image */

const departmentImages = {
    "101": "../assets/images/departments/cardiology.jpg",
    "102": "../assets/images/departments/neurology.webp",
    "103": "../assets/images/departments/orthopedics.jpg",
    "104": "../assets/images/departments/pediatric.jpeg",
    "105": "../assets/images/departments/generalmedicine.webp",
    "106": "../assets/images/departments/dermatology.webp",
    "107": "../assets/images/departments/psychiatrist.jpeg"
};


/* Show selected department */

function showDepartment(index) {

    if (departments.length === 0) {
        return;
    }

    currentDepartment = index;

    const department = departments[currentDepartment];

    /* Change department name */

    document.getElementById("departmentName").textContent =
        department.dept_name;


    /* Change department ID */

    document.getElementById("departmentId").textContent =
        "Department ID: " + department.dept_id;


    /* Change image title */

    document.getElementById("imageDepartmentName").textContent =
        department.dept_name;


    /* Get image */

    const image =
        document.getElementById("departmentImage");


    /* Find image using department ID */

    const imagePath =
        departmentImages[String(department.dept_id)];


    /* Display image */

    if (imagePath) {

        image.src = imagePath;

        image.alt =
            department.dept_name + " Department";

    } else {

        image.src =
            "../assets/images/hospital-hero.png";

        image.alt =
            department.dept_name + " Department";

    }

}


/* NEXT button */

function nextDepartment() {

    if (departments.length === 0) {
        return;
    }

    currentDepartment++;

    if (currentDepartment >= departments.length) {
        currentDepartment = 0;
    }

    showDepartment(currentDepartment);

}


/* PREVIOUS button */

function previousDepartment() {

    if (departments.length === 0) {
        return;
    }

    currentDepartment--;

    if (currentDepartment < 0) {
        currentDepartment = departments.length - 1;
    }

    showDepartment(currentDepartment);

}


/* Load first department */

document.addEventListener("DOMContentLoaded", function() {

    if (departments.length > 0) {
        showDepartment(0);
    }

});

</script>


<?php
require_once "../includes/footer.php";
?>