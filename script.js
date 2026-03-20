const userForm = document.getElementById('userForm');
const usersTable = document.getElementById('usersTable');
const userId = document.getElementById('userId');

function fetchUsers(){
    fetch('server/read.php')
    .then(res => res.json())
    .then(data => {
        let html = `<table class="w-full border-collapse border border-gray-300">
        <tr class="bg-gray-200"><th>Name</th><th>Email</th><th>Image</th><th>Actions</th></tr>`;
        data.forEach(user =>{
            html += `<tr>
            <td class="border p-2">${user.name}</td>
            <td class="border p-2">${user.email}</td>
            <td class="border p-2">${user.image ? `<img src="data/uploads/${user.image}" class="w-16 h-16 object-cover" />` : ''}</td>
           <td class="border p-2">
            <button onclick="editUser(${user.id})" class="bg-yellow-400 px-2 py-1 rounded">Edit</button>
            <button onclick="deleteUser(${user.id})" class="bg-red-400 px-2 py-1 rounded">Delete</button>
            </td>
        </tr>`;
        });
        html += `</table>`;
        usersTable.innerHTML = html;
    });
}

userForm.addEventListener('submit', function(e){
    e.preventDefault();
    let formData = new FormData();
    formData.append('name', document.getElementById('name').value);
    formData.append('email', document.getElementById('email').value);
    formData.append('image', document.getElementById('image').files[0]);
    if(userId.value) formData.append('id', userId.value);

    let url = userId.value ? 'server/update.php' : 'server/create.php';
    fetch(url, {method: 'POST', body: formData})
    .then(res => res.json())
    .then(data => {
        alert(data.message);
        userForm.reset();
        userId.value = '';
        fetchUsers();
    });
});

function editUser(id){
    fetch('server/read.php?id=' + id)
    .then(res => res.json())
    .then(user => {
        document.getElementById('name').value = user.name;
        document.getElementById('email').value = user.email;
        userId.value = user.id;
    });
}

function deleteUser(id){
    if(confirm('Are you sure?')){
        fetch('server/delete.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'id=' + id
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            fetchUsers();
        });
    }
}

// Initial Load
fetchUsers();
