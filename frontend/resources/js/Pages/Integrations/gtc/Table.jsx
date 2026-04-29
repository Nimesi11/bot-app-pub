export function Table({offers, deleteOffer, editOffer}) {

    return <table className="table">
        <thead>
        <tr>
            <th scope="col">№</th>
            <th scope="col">Имя</th>
            <th scope="col">Ссылка</th>
            <th scope="col"></th>
        </tr>
        </thead>
        <tbody>
        {
            offers.map((offer, index) => {
                return <tr key={index}>
                    <th scope="row">{index}</th>
                    <td>{offer.name}</td>
                    <td>{offer.offer_endpoint_url}</td>
                    <td>
                        <button type="button"
                                className="btn btn-danger btn-sm"
                                onClick={() => deleteOffer(parseInt(offer.id, 10))}>Del
                        </button>
                        <button type="button"
                                className="btn btn-info btn-sm"
                                onClick={() => editOffer(parseInt(offer.id, 10))}>Edit
                        </button>
                    </td>
                </tr>;
            })
        }
        </tbody>
    </table>;
}