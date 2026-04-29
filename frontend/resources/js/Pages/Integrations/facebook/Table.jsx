export function Table({pixels, deletePixel, editPixel, copyPixel}) {

    return <table className="table">
        <thead>
        <tr>
            <th scope="col">№</th>
            <th scope="col">Имя</th>
            <th scope="col">Пиксель</th>
            <th scope="col">Токен пикселя</th>
            <th scope="col">Кейтаро домен</th>
            <th scope="col">Токен кейтаро</th>
            <th scope="col">sub1</th>
            <th scope="col">sub2</th>
            <th scope="col">sub3</th>
            <th scope="col"></th>
        </tr>
        </thead>
        <tbody>
        {
            pixels.map((pixel, index) => {
                return <tr key={index}>
                    <th scope="row">{index}</th>
                    <td>{pixel.name}</td>
                    <td>{pixel.pixel_id}</td>
                    <td>*****</td>
                    <td>{pixel.keitaro_url}</td>
                    <td>*****</td>
                    <td>{pixel.sub1}</td>
                    <td>{pixel.sub2}</td>
                    <td>{pixel.sub3}</td>
                    <td>
                        <button type="button"
                                className="btn btn-danger btn-sm"
                                onClick={() => deletePixel(parseInt(pixel.id, 10))}>Del
                        </button>
                        <button type="button"
                                className="btn btn-info btn-sm"
                                onClick={() => editPixel(parseInt(pixel.id, 10))}>Edit
                        </button>
                        <button type="button"
                                className="btn btn-info btn-sm"
                                onClick={() => copyPixel(parseInt(pixel.id, 10))}>Copy
                        </button>
                    </td>
                </tr>;
            })
        }
        </tbody>
    </table>;
}