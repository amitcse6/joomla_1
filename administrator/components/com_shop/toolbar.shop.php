<?php
/**
 * Shop Toolbar Helper
 */
class TOOLBAR_shop {
    
    function _DEFAULT() {
        mosMenuBar::startTable();
        mosMenuBar::custom('categories', 'category.png', 'category_f2.png', 'Categories', false);
        mosMenuBar::spacer();
        mosMenuBar::publishList();
        mosMenuBar::unpublishList();
        mosMenuBar::spacer();
        mosMenuBar::addNew();
        mosMenuBar::editList();
        mosMenuBar::spacer();
        mosMenuBar::deleteList();
        mosMenuBar::endTable();
    }
    
    function _EDIT() {
        mosMenuBar::startTable();
        mosMenuBar::save();
        mosMenuBar::spacer();
        mosMenuBar::cancel();
        mosMenuBar::endTable();
    }
    
    function _CATEGORIES() {
        mosMenuBar::startTable();
        mosMenuBar::custom('newcat', 'new.png', 'new_f2.png', 'New', false);
        mosMenuBar::custom('editA', 'edit.png', 'edit_f2.png', 'Edit', true);
        mosMenuBar::spacer();
        mosMenuBar::custom('removecat', 'delete.png', 'delete_f2.png', 'Delete', false);
        mosMenuBar::endTable();
    }
    
    function _EDITCAT() {
        mosMenuBar::startTable();
        mosMenuBar::custom('savecat', 'save.png', 'save_f2.png', 'Save', false);
        mosMenuBar::spacer();
        mosMenuBar::custom('cancelcat', 'cancel.png', 'cancel_f2.png', 'Cancel', false);
        mosMenuBar::endTable();
    }
}
?>