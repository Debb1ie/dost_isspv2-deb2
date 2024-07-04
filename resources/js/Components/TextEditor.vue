<template>
  <div>
    <ckeditor :editor="editor" v-model="internalValue" :config="editorConfig" :isReadOnly="isReadOnly"></ckeditor>
  </div>
</template>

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
    isReadOnly: { // New prop for controlling read-only mode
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
        height: '250px', // Set the height here
        // Add or modify other configuration options as needed
      },
    };
  },
  watch: {
    internalValue(newValue) {
      this.$emit('update:modelValue', newValue);
    },
    modelValue(newValue) {
      this.internalValue = newValue;
    }
  },
  mounted() {
    this.editorConfig = { ...this.editorConfig, isReadOnly: this.isReadOnly }; // Apply read-only mode based on prop
  }
};
</script>
<!-- <template>
    <div class="overflow-hidden">
        <main id="txtEditor">
            <div class="text-editor-container overflow-hidden">
                <Editor api-key="3j7e5h1qb2kwmkqofl59zvx02rosp4vy498wexqyb3bnoz98"
                    :init="{
                        selector: 'textarea',
                        placeholder: 'Type something...',
                        plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount linkchecker',
                        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
                        menubar: false,
                        setup(editor) {
                        editor.on('Change', () => {
                            $emit('update:modelValue', editor.getContent());
                        });
                        },
                    }" style="position: fixed; bottom: 0; right: 0; z-index: 0; height:400px; overflow-y: auto;"
                    v-model="modelValue"
                    />
            </div>
        </main>
    </div>
</template>
  <script>
  import { defineComponent, toRefs } from 'vue';
  import Editor from '@tinymce/tinymce-vue';
  
  export default defineComponent({
    name: 'TextEditor',
    components: { Editor },
    props: {
      modelValue: {
        type: String,
        default: '',
      },
    },
    setup(props, { emit }) {
      const { modelValue } = toRefs(props);
  
      return {
        modelValue,
      };
    },
  });
  </script>
  <style scoped>
    .text-editor-container {
        position: relative;
        z-index: 0;
        overflow-y: auto;
    }
  </style> -->
