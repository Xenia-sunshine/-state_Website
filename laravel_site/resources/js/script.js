$(document).ready(function() {
    // Функция для отправки данных формы (POST)
    $('form').submit(function(event) {
        event.preventDefault(); // Предотвращаем стандартную отправку формы

        var formData = $(this).serialize(); // Получаем данные формы в виде строки

        $.ajax({
            url: "{{ route('contacts.store') }}", // Маршрут для сохранения контакта
            type: "POST",
            data: formData,
            dataType: "json", // Ожидаем JSON в ответ
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // Добавляем CSRF-токен
            },
            success: function(response) {
                // Отображаем модальное окно с сообщением об успехе
                alert(response.message); // Простое модальное окно

                // Обновляем список контактов (вызываем функцию getContacts)
                getContacts();

                // Сброс формы
                $('form')[0].reset();
            },
            error: function(xhr, status, error) {
                // Обрабатываем ошибки валидации или другие ошибки
                var errors = xhr.responseJSON.errors;
                var errorMessage = '';
                $.each(errors, function(key, value) {
                    errorMessage += value + '<br>';
                });
                alert('Ошибка: ' + errorMessage); // Отображаем ошибки
            }
        });
    });

    // Функция для получения списка контактов (GET)
    function getContacts() {
        $.ajax({
            url: "{{ route('contacts.get') }}", // Маршрут для получения списка контактов
            type: "GET",
            dataType: "json",
            success: function(data) {
                // Обновляем список контактов на странице
                var contactsList = '<ul>';
                $.each(data, function(index, contact) {
                    contactsList += '<li>' + contact.name + ' - ' + contact.email + '</li>';
                });
                contactsList += '</ul>';

                $('#contacts-list').html(contactsList); // Обновляем элемент с ID 'contacts-list'
            },
            error: function(xhr, status, error) {
                console.error("Ошибка при получении контактов:", error);
            }
        });
    }

    // Вызываем getContacts при загрузке страницы
    getContacts();

    //Обновление по таймеру
    setInterval(getContacts, 5000)
});
