<h2>Создать тарифный план</h2>
<form enctype="multipart/form-data" action="../php/createProduct.php" class="form_control" method="post">
    <!-- Иконка/Изображение тарифа -->
    <input name="file" type="file" class="form_control-input" required>
    
    <!-- Название тарифа (placeholder изменен под вашу тему) -->
    <input name="title" type="text" placeholder="Название тарифа" class="form_control-input" required>
    
    <!-- Дополнительная информация -->
    <input name="additional" type="text" placeholder="Тип подключения (ГТС / Оптика)" class="form_control-input">
    
    <!-- Стоимость -->
    <input name="price" type="text" placeholder="Абонентская плата (руб/мес)" class="form_control-input" required>
    
    <!-- Объем услуг (вместо веса — минуты или скорость) -->
    <input name="weight" type="number" placeholder="Пакет минут (или Скорость Мбит/с)" class="form_control-input">
    
    <!-- Описание условий -->
    <textarea name="description" placeholder="Подробное описание тарифа" class="form_control-input"></textarea>
    
    <button type="submit" class="form_control-btn">Создать</button>
</form>
