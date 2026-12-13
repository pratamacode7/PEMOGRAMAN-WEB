const dataList = [];
const input = document.getElementById("hari");
const addButton = document.getElementById("tambah");
const list = document.getElementById("daftar-hari");

function tampilkanDaftar() {
    list.innerHTML = "";

    dataList.forEach((data, index) => {
        const item = document.createElement("li");
        item.textContent = data;

        const deleteButton = document.createElement("button");
        deleteButton.type = "button";
        deleteButton.textContent = "Hapus";
        deleteButton.addEventListener("click", () => {
            dataList.splice(index, 1);
            tampilkanDaftar();
        });

        item.append(" ", deleteButton);
        list.appendChild(item);
    });
}

function tambahData() {
    const data = input.value.trim();

    if (data === "") {
        alert("Masukkan nama hari terlebih dahulu.");
        input.focus();
        return;
    }

    dataList.push(data);
    input.value = "";
    tampilkanDaftar();
    input.focus();
}

addButton.addEventListener("click", tambahData);

input.addEventListener("keydown", (event) => {
    if (event.key === "Enter") {
        tambahData();
    }
});
