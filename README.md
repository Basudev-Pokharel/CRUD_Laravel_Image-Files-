## 🛠 CRUD Operations on Images in  Laravel

This project allows full **CRUD functionality for image files**:

| Action | Description |
|--------|-------------|
| ➕ Create | Upload new images through a form |
| 👁 Read | Display uploaded images using public URLs |
| ✏️ Update | Replace existing images with new ones |
| ❌ Delete | Remove images from both storage and database |

All files are stored in **`storage/app/public`**, and only their **paths are saved in the database**.

## 🚦 User Routes (Resource Controller)

The application uses Laravel’s **resourceful routing** for user management.  
Below are the available routes handled by `UserController`:

| Method     | URI              | Name           | Action                     | Description                      |
|-----------|------------------|----------------|----------------------------|----------------------------------|
| GET /     | `/user`          | `user.index`   | `UserController@index`     | Display a listing of users       |
| GET /     | `/user/create`   | `user.create`  | `UserController@create`    | Show form to create a new user   |
| POST      | `/user`          | `user.store`   | `UserController@store`     | Store a newly created user       |
| GET /     | `/user/{user}`   | `user.show`    | `UserController@show`      | Display a specific user          |
| GET /     | `/user/{user}/edit` | `user.edit` | `UserController@edit`      | Show form to edit an existing user |
| PUT/PATCH | `/user/{user}`   | `user.update`  | `UserController@update`    | Update an existing user          |
| DELETE    | `/user/{user}`   | `user.destroy` | `UserController@destroy`   | Remove an existing user          |

---

### 📌 Route Definition

These routes are automatically registered using:

```php
Route::resource('user', UserController::class);
```

## 📸 Uploaded Images Preview

<div style="display: flex; flex-wrap: wrap; gap: 10px;">
  <img src="photos\homr.png" alt="Image 1"  style="border-radius: 8px;">
  <img src="photos\image.png" alt="Image 2"  style="border-radius: 8px;">
</div>


