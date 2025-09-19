<?php  
require_once '../classloader.php';

if (isset($_POST['insertNewUserBtn'])) {
	$username = htmlspecialchars(trim($_POST['username']));
	$email = htmlspecialchars(trim($_POST['email']));
	$password = trim($_POST['password']);
	$confirm_password = trim($_POST['confirm_password']);

	if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {

		if ($password == $confirm_password) {

			if (!$userObj->usernameExists($username)) {

				// ensure admin registrations are flagged as admin
				if ($userObj->registerUser($username, $email, $password, true)) {
					header("Location: ../login.php");
				}

				else {
					$_SESSION['message'] = "An error occured with the query!";
					$_SESSION['status'] = '400';
					header("Location: ../register.php");
				}
			}

			else {
				$_SESSION['message'] = $username . " as username is already taken";
				$_SESSION['status'] = '400';
				header("Location: ../register.php");
			}
		}
		else {
			$_SESSION['message'] = "Please make sure both passwords are equal";
			$_SESSION['status'] = '400';
			header("Location: ../register.php");
		}
	}
	else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../register.php");
	}
}

if (isset($_POST['loginUserBtn'])) {
	$email = trim($_POST['email']);
	$password = trim($_POST['password']);

	if (!empty($email) && !empty($password)) {

		if ($userObj->loginUser($email, $password)) {
			header("Location: ../index.php");
		}
		else {
			$_SESSION['message'] = "Username/password invalid";
			$_SESSION['status'] = "400";
			header("Location: ../login.php");
		}
	}

	else {
		$_SESSION['message'] = "Please make sure there are no empty input fields";
		$_SESSION['status'] = '400';
		header("Location: ../login.php");
	}

}

if (isset($_GET['logoutUserBtn'])) {
	$userObj->logout();
	header("Location: ../../index.php");
}

if (isset($_POST['insertAdminArticleBtn'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$author_id = $_SESSION['user_id'];
	$category_id = isset($_POST['category_id']) && !empty($_POST['category_id']) ? $_POST['category_id'] : null;
	
	// Handle image upload
	$image_path = null;
	if (isset($_FILES['article_image']) && $_FILES['article_image']['error'] === UPLOAD_ERR_OK) {
		$image_path = $articleObj->uploadImage($_FILES['article_image']);
		if ($image_path === false) {
			$_SESSION['message'] = "Image upload failed. Please check file type and size.";
			$_SESSION['status'] = '400';
			header("Location: ../index.php");
			exit();
		}
	}
	
	if ($articleObj->createArticle($title, $description, $author_id, true, $image_path, $category_id)) {
		header("Location: ../index.php");
	}

}

if (isset($_POST['editArticleBtn'])) {
	$title = $_POST['title'];
	$description = $_POST['description'];
	$article_id = $_POST['article_id'];
	$category_id = isset($_POST['category_id']) && !empty($_POST['category_id']) ? $_POST['category_id'] : null;
	if ($articleObj->updateArticle($article_id, $title, $description, $category_id)) {
		header("Location: ../articles_submitted.php");
	}
}

if (isset($_POST['deleteArticleBtn'])) {
	$article_id = $_POST['article_id'];
	
	// Get article details before deletion
	$article = $articleObj->getArticleById($article_id);
	
	if ($article) {
		// Delete the article
		$deleted = $articleObj->deleteArticle($article_id);
		
		if ($deleted) {
			// Create notification for the author
			$message = "Your article '" . htmlspecialchars($article['title']) . "' has been deleted by an administrator.";
			$notificationObj->createNotification($article['author_id'], $message, 'warning');
		}
		
		echo $deleted;
	} else {
		echo false;
	}
}

if (isset($_POST['updateArticleVisibility'])) {
	$article_id = $_POST['article_id'];
	$status = $_POST['status'];
	echo $articleObj->updateArticleVisibility($article_id,$status);
}

// Category management
if (isset($_POST['action'])) {
	$action = $_POST['action'];
	
	if ($action === 'add_category') {
		$name = trim($_POST['name']);
		$description = isset($_POST['description']) ? trim($_POST['description']) : null;
		$color = isset($_POST['color']) ? $_POST['color'] : '#6CCFF6';
		
		if (!empty($name)) {
			if (!$categoryObj->categoryNameExists($name)) {
				if ($categoryObj->createCategory($name, $description, $color)) {
					echo 'success';
				} else {
					echo 'Failed to create category';
				}
			} else {
				echo 'Category name already exists';
			}
		} else {
			echo 'Category name is required';
		}
	}
	
	elseif ($action === 'edit_category') {
		$category_id = $_POST['category_id'];
		$name = trim($_POST['name']);
		$description = isset($_POST['description']) ? trim($_POST['description']) : null;
		$color = isset($_POST['color']) ? $_POST['color'] : '#6CCFF6';
		
		if (!empty($name)) {
			if (!$categoryObj->categoryNameExists($name, $category_id)) {
				if ($categoryObj->updateCategory($category_id, $name, $description, $color)) {
					echo 'success';
				} else {
					echo 'Failed to update category';
				}
			} else {
				echo 'Category name already exists';
			}
		} else {
			echo 'Category name is required';
		}
	}
	
	elseif ($action === 'delete_category') {
		$category_id = $_POST['category_id'];
		
		if ($categoryObj->deleteCategory($category_id)) {
			echo 'success';
		} else {
			echo 'Failed to delete category';
		}
	}
}