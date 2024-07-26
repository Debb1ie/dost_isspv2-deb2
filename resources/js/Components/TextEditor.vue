<template>
  <ckeditor :editor="editor" v-model="internalValue" :config="editorConfig" @ready="onEditorReady"></ckeditor>
</template>
<!-- to disable, for sp and ap related, add :readonly="isDisabled" and the id="textEditorReadOnly"
 And make sure to import the mixin/disableFormMixin.js -->
<script>
import CKEditor from '@ckeditor/ckeditor5-vue';
import ClassicEditor from '@ckeditor/ckeditor5-build-classic';

export default {
  components: {
    ckeditor: CKEditor.component
  },
  props: {
    modelValue: {
      type: String,
      default: ''
    },
    readonly: { // Add readonly prop
      type: Boolean,
      default: false
    }
  },
  data() {
    return {
      editor: ClassicEditor,
      internalValue: this.modelValue,
      editorConfig: {
        // CKEditor configuration options
        height: '300px'
      },
      editorInstance: null,
    };
  },
  watch: {
    internalValue(newValue) {
      this.$emit('update:modelValue', newValue);
    },
    modelValue(newValue) {
      this.internalValue = newValue;
    },
    readonly(newValue) {
      this.toggleReadOnlyMode(newValue);
    }
  },
  methods: {
    onEditorReady(editor) {
      this.editorInstance = editor;
      this.toggleReadOnlyMode(this.readonly);
    },
    toggleReadOnlyMode(isReadOnly) {
      if (this.editorInstance) {
        if (isReadOnly) {
          this.editorInstance.enableReadOnlyMode('textEditorReadOnly');
        } else {
          this.editorInstance.disableReadOnlyMode('textEditorReadOnly');
        }
      }
    },
  }
};
</script>