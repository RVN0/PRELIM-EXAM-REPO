<?php  
require_once '../classloader.php';

// Admin registration
if (isset($_POST['insertNewAdminBtn'])) {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $contact_number = htmlspecialchars(trim($_POST['contact_number']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {
        if ($password == $confirm_password) {
            if (!$userObj->usernameExists($username)) {
                if ($userObj->registerUser($username, $email, $password, $contact_number, 0, 1)) {
                    $_SESSION['message'] = "Administrator registered successfully. Please login.";
                    $_SESSION['status'] = '200';
                    header("Location: ../login.php");
                } else {
                    $_SESSION['message'] = "An error occured with the query!";
                    $_SESSION['status'] = '400';
                    header("Location: ../register.php");
                }
            } else {
                $_SESSION['message'] = $username . " as username is already taken";
                $_SESSION['status'] = '400';
                header("Location: ../register.php");
            }
        } else {
            $_SESSION['message'] = "Please make sure both passwords are equal";
            $_SESSION['status'] = '400';
            header("Location: ../register.php");
        }
    } else {
        $_SESSION['message'] = "Please make sure there are no empty input fields";
        $_SESSION['status'] = '400';
        header("Location: ../register.php");
    }
}

// Admin login
if (isset($_POST['loginUserBtn'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        if ($userObj->loginUser($email, $password)) {
            if ($userObj->isFiverrAdministrator()) {
                header("Location: ../dashboard.php");
            } else {
                $_SESSION['message'] = "You are not an administrator";
                $_SESSION['status'] = '400';
                header("Location: ../login.php");
            }
        } else {
            $_SESSION['message'] = "Username/password invalid";
            $_SESSION['status'] = "400";
            header("Location: ../login.php");
        }
    } else {
        $_SESSION['message'] = "Please make sure there are no empty input fields";
        $_SESSION['status'] = '400';
        header("Location: ../login.php");
    }
}

// Categories & Subcategories (moved from client/core/handleAdminForms.php)
// Guard: admin only
if (!$userObj->isLoggedIn() || !$userObj->isFiverrAdministrator()) {
    // allow registration/login above, but for other actions enforce admin
}

// Add Category
if (isset($_POST['addCategoryBtn'])) {
    $category_name = htmlspecialchars(trim($_POST['category_name']));
    $category_description = htmlspecialchars(trim($_POST['category_description']));
    if (!empty($category_name)) {
        if ($categoryObj->categoryNameExists($category_name)) {
            $_SESSION['message'] = "Category name already exists!";
            $_SESSION['status'] = '400';
        } else {
            if ($categoryObj->createCategory($category_name, $category_description)) {
                $_SESSION['message'] = "Category added successfully!";
                $_SESSION['status'] = '200';
            } else {
                $_SESSION['message'] = "An error occurred while adding the category!";
                $_SESSION['status'] = '400';
            }
        }
    } else {
        $_SESSION['message'] = "Category name is required!";
        $_SESSION['status'] = '400';
    }
    header("Location: ../dashboard.php");
}

// Update Category
if (isset($_POST['updateCategoryBtn'])) {
    $category_id = $_POST['category_id'];
    $category_name = htmlspecialchars(trim($_POST['category_name']));
    $category_description = htmlspecialchars(trim($_POST['category_description']));
    if (!empty($category_name)) {
        if ($categoryObj->categoryNameExists($category_name, $category_id)) {
            $_SESSION['message'] = "Category name already exists!";
            $_SESSION['status'] = '400';
        } else {
            if ($categoryObj->updateCategory($category_id, $category_name, $category_description)) {
                $_SESSION['message'] = "Category updated successfully!";
                $_SESSION['status'] = '200';
            } else {
                $_SESSION['message'] = "An error occurred while updating the category!";
                $_SESSION['status'] = '400';
            }
        }
    } else {
        $_SESSION['message'] = "Category name is required!";
        $_SESSION['status'] = '400';
    }
    header("Location: ../dashboard.php");
}

// Delete Category
if (isset($_GET['deleteCategory'])) {
    $category_id = $_GET['deleteCategory'];
    if ($categoryObj->deleteCategory($category_id)) {
        $_SESSION['message'] = "Category deleted successfully!";
        $_SESSION['status'] = '200';
    } else {
        $_SESSION['message'] = "An error occurred while deleting the category!";
        $_SESSION['status'] = '400';
    }
    header("Location: ../dashboard.php");
}

// Add Subcategory
if (isset($_POST['addSubcategoryBtn'])) {
    $category_id = $_POST['category_id'];
    $subcategory_name = htmlspecialchars(trim($_POST['subcategory_name']));
    $subcategory_description = htmlspecialchars(trim($_POST['subcategory_description']));
    if (!empty($subcategory_name) && !empty($category_id)) {
        if ($subcategoryObj->subcategoryNameExists($subcategory_name, $category_id)) {
            $_SESSION['message'] = "Subcategory name already exists in this category!";
            $_SESSION['status'] = '400';
        } else {
            if ($subcategoryObj->createSubcategory($category_id, $subcategory_name, $subcategory_description)) {
                $_SESSION['message'] = "Subcategory added successfully!";
                $_SESSION['status'] = '200';
            } else {
                $_SESSION['message'] = "An error occurred while adding the subcategory!";
                $_SESSION['status'] = '400';
            }
        }
    } else {
        $_SESSION['message'] = "Subcategory name and category are required!";
        $_SESSION['status'] = '400';
    }
    header("Location: ../dashboard.php");
}

// Update Subcategory
if (isset($_POST['updateSubcategoryBtn'])) {
    $subcategory_id = $_POST['subcategory_id'];
    $category_id = $_POST['category_id'];
    $subcategory_name = htmlspecialchars(trim($_POST['subcategory_name']));
    $subcategory_description = htmlspecialchars(trim($_POST['subcategory_description']));
    if (!empty($subcategory_name) && !empty($category_id)) {
        if ($subcategoryObj->subcategoryNameExists($subcategory_name, $category_id, $subcategory_id)) {
            $_SESSION['message'] = "Subcategory name already exists in this category!";
            $_SESSION['status'] = '400';
        } else {
            if ($subcategoryObj->updateSubcategory($subcategory_id, $category_id, $subcategory_name, $subcategory_description)) {
                $_SESSION['message'] = "Subcategory updated successfully!";
                $_SESSION['status'] = '200';
            } else {
                $_SESSION['message'] = "An error occurred while updating the subcategory!";
                $_SESSION['status'] = '400';
            }
        }
    } else {
        $_SESSION['message'] = "Subcategory name and category are required!";
        $_SESSION['status'] = '400';
    }
    header("Location: ../dashboard.php");
}

// Delete Subcategory
if (isset($_GET['deleteSubcategory'])) {
    $subcategory_id = $_GET['deleteSubcategory'];
    if ($subcategoryObj->deleteSubcategory($subcategory_id)) {
        $_SESSION['message'] = "Subcategory deleted successfully!";
        $_SESSION['status'] = '200';
    } else {
        $_SESSION['message'] = "An error occurred while deleting the subcategory!";
        $_SESSION['status'] = '400';
    }
    header("Location: ../dashboard.php");
}

?>


