/** The boxes of the form, in order. */
export default [
	{
		name: "title",
		label: "Title",
		type: "text",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "edition_date",
		label: "Date of the paper",
		type: "date",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "cover_image",
		label: "Picture of the first page",
		type: "file",
		multiple: false,
		accept: "image/*",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
	{
		name: "pdf_file",
		label: "PDF file (up to 10 MB)",
		type: "file",
		multiple: false,
		accept: "application/pdf",
		value: "",
		is_visible: true,
		class: "col-md-6",
	},
];
